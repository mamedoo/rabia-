<?php
session_start();

// چک کردن session
if (!isset($_SESSION['total_price']) || $_SESSION['total_price'] <= 0) {
    die("خطا: مبلغ پرداخت معتبر نیست.");
}

$MerchantID = "xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx";  // Merchant ID واقعی‌تون رو بذارید
$Amount = (int)$_SESSION['total_price'] * 10;  // تبدیل به ریال
$Description = "پرداخت از طریق زرین‌پال";
$CallbackURL = "https://yoursite.com/verify.php?gateway=zarinpal";  // URL واقعی

$data = [
    "merchant_id" => $MerchantID,
    "amount" => $Amount,
    "description" => $Description,
    "callback_url" => $CallbackURL,
    "metadata" => [  // اختیاری: اطلاعات مشتری
        "mobile" => $_SESSION['customer_mobile'] ?? "",  // اگر داری
        "email" => $_SESSION['customer_email'] ?? ""
    ]
];

$ch = curl_init('https://payment.zarinpal.com/pg/v4/payment/request.json');
curl_setopt($ch, CURLOPT_USERAGENT, 'ZarinPal Rest Api v4');
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Accept: application/json'
]);
$result = curl_exec($ch);

// چک کردن خطای cURL
if (curl_error($ch)) {
    die("خطای cURL: " . curl_error($ch));
}
curl_close($ch);

$response = json_decode($result, true);

if (isset($response['data']['code']) && $response['data']['code'] == 100) {
    $Authority = $response['data']['authority'];
    header("Location: https://www.zarinpal.com/pg/StartPay/" . $Authority);
    exit;
} else {
    $error = $response['errors']['message'] ?? 'خطای ناشناخته';
    die("خطا در اتصال به زرین‌پال: " . $error . " (کد: " . ($response['data']['code'] ?? 'نامشخص') . ")");
}
?>