<?php
session_start();
$ref = $_GET['ref'] ?? '---';
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="styles/track.css">
<title>پرداخت موفق</title>
<style>

body{
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
    .success-box {
        background: #4b855fff;
        color: #fff;
        padding: 40px 50px;
        border-radius: 16px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        text-align: center;
        max-width: 400px;
        width: 90%;
        animation: fadeIn 1s ease-in-out;
    }

    .success-box h1 {
        margin-bottom: 20px;
        font-size: 28px;
    }

    .success-box p {
        font-size: 18px;
        margin-bottom: 10px;
    }

    .ref-code {
        font-weight: bold;
        font-size: 20px;
        background: rgba(255,255,255,0.2);
        padding: 10px 15px;
        border-radius: 8px;
        display: inline;
        margin-top: 15px;
        word-break: break-all;
    }

    .btn-home {
        margin-top: 40px;
        display: inline-block;
        padding: 12px 25px;
        background: #fff;
        color: #28a745;
        font-weight: bold;
        border-radius: 10px;
        text-decoration: none;
        transition: 0.3s;
        
    }

    .btn-home:hover {
        background: #e6f5ea;
    }

    @keyframes fadeIn {
        from {opacity: 0; transform: translateY(-20px);}
        to {opacity: 1; transform: translateY(0);}
    }
    @media screen and (max-width:768px) {
    body{
        /* display: block; */

    }
    .success-box{
        width: 100%;
        
    }
}
</style>
</head>
<body>
    <div class="success-box">
        <h1>✅ پرداخت با موفقیت انجام شد!</h1>
        <p>کد رهگیری سفارش شما:</p>
        <div class="ref-code"><?= htmlspecialchars($ref) ?></div>
        <a class="btn-home" href="index.php">بازگشت به صفحه اصلی</a>
    </div>
</body>
</html>
