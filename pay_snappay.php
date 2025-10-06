<?php
session_start();

// چک کردن session
if (!isset($_SESSION['total_price']) || $_SESSION['total_price'] <= 0) {
    die("خطا: مبلغ پرداخت معتبر نیست.");
}

$apiKey = "your-real-api-key-here"; // API Key واقعی از پنل اسنپ‌پی
$amount = (int)$_SESSION['total_price'] * 10; // تبدیل به ریال
$callback = "https://yoursite.com/verify.php?gateway=snappay"; // URL واقعی با HTTPS
$order_id = isset($_SESSION['order_id']) ? $_SESSION['order_id'] : uniqid('order_', true); // بهتره از ID سفارش دیتابیس استفاده کنید

$data = [
    "amount" => $amount,
    "callback" => $callback,
    "order_id" => $order_id,
    "description" => "پرداخت از طریق اسنپ‌پی"
];

$ch = curl_init("https://api.snappay.ir/v1/payment");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer " . $apiKey,
    "Content-Type: application/x-www-form-urlencoded"
]);

$response = curl_exec($ch);

// چک کردن خطای cURL
if ($response === false) {
    die("خطای cURL: " . curl_error($ch));
}
curl_close($ch);

$result = json_decode($response, true);

// چک کردن پاسخ API
if (json_last_error() !== JSON_ERROR_NONE) {
    die("خطا در پردازش پاسخ JSON از اسنپ‌پی");
}

if (isset($result["success"]) && $result["success"] === true && !empty($result["link"])) {
    header("Location: " . $result["link"]);
    exit;
} else {
    $error = isset($result["message"]) ? $result["message"] : "خطای ناشناخته";
    die("❌ خطا در ایجاد تراکنش: " . htmlspecialchars($error));
}
?>