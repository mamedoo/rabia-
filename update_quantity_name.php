<?php
require "config.php";
require "auth.php";

$input = json_decode(file_get_contents("php://input"), true);
$key = $input['key'] ?? null;
$qty = intval($input['qty'] ?? 0);

if(!$key){
    echo json_encode(['success'=>false, 'message'=>'key missing']);
    exit;
}

// فرضا اطلاعات محصول و تعداد در session است
if(isset($_SESSION['cart'][$key])){
    $_SESSION['cart'][$key] = $qty;
    // فرضا برای نام محصول باید از دیتابیس یا sessionmeta بخوانیم
    $productName = "نام محصول"; // باید جایگزین کنی با متد خودت برای نام اصلی محصول
    if(isset($_SESSION['cartmeta'][$key]['title'])){
        $productName = $_SESSION['cartmeta'][$key]['title'];
    }

    $title = $qty." عدد ".$productName;

    echo json_encode(['success'=>true, 'title'=>$title]);
    exit;
}

echo json_encode(['success'=>false, 'message'=>'key not found']);
exit;
?>
