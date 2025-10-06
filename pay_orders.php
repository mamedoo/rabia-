<?php
require "config.php";
require "auth.php";
requireLogin();

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $order_id = (int)($_POST['order_id'] ?? 0);

    $stmt = $conn->prepare("SELECT user_id,total_price,status FROM orders WHERE id=?");
    $stmt->bind_param("i",$order_id);
    $stmt->execute();
    $order = $stmt->get_result()->fetch_assoc();

    if (!$order || $order['user_id'] != $_SESSION['user_id']) {
        die("سفارش یافت نشد یا به شما تعلق ندارد.");
    }
    if ($order['status']!=='waiting_payment') {
        die("این سفارش دیگر قابل پرداخت نیست.");
    }

    // فقط همین سفارش ذخیره میشه در سشن
    $_SESSION['order_id'] = $order_id;
    $_SESSION['total_price'] = $order['total_price'];

    // میره به انتخاب درگاه
    header("Location: choose_gateway.php?order_id=".$order_id);
    exit;
}
die("درخواست نامعتبر");
