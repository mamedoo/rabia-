<?php
session_start();
require "config.php"; // اتصال به دیتابیس

// اعتبارسنجی اولیه
if (!isset($_SESSION['order_id']) || !isset($_SESSION['total_price']) || $_SESSION['order_id'] <= 0 || $_SESSION['total_price'] <= 0) {
    die("اطلاعات سفارش یافت نشد.");
}

$order_id = (int)$_SESSION['order_id'];
$total_price = (int)$_SESSION['total_price'];

// بررسی پرداخت زرین‌پال
if (isset($_GET['gateway']) && $_GET['gateway'] === 'zarinpal' && isset($_GET['Authority'])) {
    $MerchantID = "xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx"; // Merchant ID واقعی
    $Authority = filter_var($_GET['Authority'], FILTER_SANITIZE_STRING);
    $Amount = $total_price * 10; // تبدیل به ریال

    if (!isset($_GET['Status']) || $_GET['Status'] !== 'OK') {
        die("❌ پرداخت توسط کاربر لغو شد (زرین‌پال)");
    }

    $data = [
        "merchant_id" => $MerchantID,
        "authority" => $Authority,
        "amount" => $Amount
    ];

    $ch = curl_init("https://payment.zarinpal.com/pg/v4/payment/verify.json");
    curl_setopt($ch, CURLOPT_USERAGENT, 'ZarinPal Rest Api v4');
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Accept: application/json'
    ]);

    $result = curl_exec($ch);
    if ($result === false) {
        die("خطای cURL: " . curl_error($ch));
    }
    curl_close($ch);

    $response = json_decode($result, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        die("خطا در پردازش پاسخ JSON از زرین‌پال");
    }

    if (isset($response['data']['code']) && in_array($response['data']['code'], [100, 101])) {
        $ref_id = $response['data']['ref_id'] ?? '';

        // به‌روزرسانی سفارش در دیتابیس
        $stmt = $conn->prepare("UPDATE orders SET status='paid', ref_id=? WHERE id=?");
        $stmt->bind_param("si", $ref_id, $order_id);
        $stmt->execute();
        $stmt->close();

        // پاک کردن سشن
        unset($_SESSION['cart'], $_SESSION['cart_meta'], $_SESSION['total_price'], $_SESSION['order_id']);

        // هدایت به صفحه موفقیت
        header("Location: success.php?ref=" . urlencode($ref_id));
        exit;
    } else {
        $error = $response['errors']['message'] ?? 'خطای ناشناخته';
        die("❌ پرداخت ناموفق زرین‌پال - خطا: " . htmlspecialchars($error));
    }
}

// بررسی پرداخت اسنپ‌پی
elseif (isset($_GET['gateway']) && $_GET['gateway'] === 'snappay' && isset($_GET['order_id'])) {
    $apiKey = "your-real-api-key-here"; // API Key واقعی
    $order_id_param = filter_var($_GET['order_id'], FILTER_SANITIZE_STRING);

    // چک کردن مطابقت order_id
    if ($order_id_param !== (string)$order_id) {
        die("❌ خطا: شماره سفارش نامعتبر است");
    }

    $data = [
        "order_id" => $order_id_param
    ];

    $ch = curl_init("https://api.snappay.ir/v1/payment/verify"); // endpoint فرضی، باید چک بشه
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer " . $apiKey,
        "Content-Type: application/x-www-form-urlencoded"
    ]);

    $response = curl_exec($ch);
    if ($response === false) {
        die("خطای cURL: " . curl_error($ch));
    }
    curl_close($ch);

    $result = json_decode($response, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        die("خطا در پردازش پاسخ JSON از اسنپ‌پی");
    }

    if (isset($result["success"]) && $result["success"] === true) {
        $ref_id = $result["ref_id"] ?? $order_id; // اگر ref_id وجود نداشته باشه، order_id رو ذخیره کن

        // به‌روزرسانی سفارش در دیتابیس
        $stmt = $conn->prepare("UPDATE orders SET status='paid', ref_id=? WHERE id=?");
        $stmt->bind_param("si", $ref_id, $order_id);
        $stmt->execute();
        $stmt->close();

        // پاک کردن سشن
        unset($_SESSION['cart'], $_SESSION['cart_meta'], $_SESSION['total_price'], $_SESSION['order_id']);

        // هدایت به صفحه موفقیت
        header("Location: success.php?ref=" . urlencode($ref_id));
        exit;
    } else {
        $error = isset($result["message"]) ? $result["message"] : "خطای ناشناخته";
        die("❌ پرداخت ناموفق اسنپ‌پی - خطا: " . htmlspecialchars($error));
    }
} else {
    die("درگاه پرداخت نامعتبر یا اطلاعات ناقص است.");
}
?>