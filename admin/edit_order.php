<?php
require "../config.php"; 
require "../auth.php";

if(!isAdmin()){ 
  header("Location: ../index.php"); 
  exit; 
}

$id = (int)($_GET['id'] ?? 0);
$order = $conn->query("SELECT * FROM orders WHERE id=$id")->fetch_assoc();
if(!$order){ die("سفارش یافت نشد."); }

// چک وجود ستون post_tracking برای جلوگیری از خطا
$hasPostTracking = false;
$colCheck = $conn->query("SELECT 1 
                          FROM INFORMATION_SCHEMA.COLUMNS 
                          WHERE TABLE_SCHEMA = DATABASE()
                            AND TABLE_NAME = 'orders'
                            AND COLUMN_NAME = 'post_tracking'");
if($colCheck && $colCheck->num_rows > 0){
  $hasPostTracking = true;
}

if($_SERVER['REQUEST_METHOD']==='POST'){
  $status = $_POST['status'];
  $post_tracking = trim($_POST['post_tracking'] ?? '');

  if($hasPostTracking){
    $stmt = $conn->prepare("UPDATE orders SET status=?, post_tracking=? WHERE id=?");
    $stmt->bind_param("ssi", $status, $post_tracking, $id);
  } else {
    // ستون وجود ندارد؛ فقط وضعیت را آپدیت کن تا ارور نگیری
    $stmt = $conn->prepare("UPDATE orders SET status=? WHERE id=?");
    $stmt->bind_param("si", $status, $id);
  }

  $stmt->execute();
  header("Location: dashboard.php");
  exit;
}
if($_SERVER['REQUEST_METHOD']==='POST'){
  $status = $_POST['status'];
  $post_tracking = trim($_POST['post_tracking']);
  $stmt = $conn->prepare("UPDATE orders SET status=?, post_tracking=? WHERE id=?");
  $stmt->bind_param("ssi",$status,$post_tracking,$id);
  $stmt->execute();
  header("Location: dashboard.php");
  exit;
}
?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>ویرایش سفارش</title>
  <link rel="stylesheet" href="/styles/app.css">
  <style>
    body{font-family:tahoma;background:#f9f9f9;padding:20px}
    .form-box{background:#fff;padding:20px;border-radius:10px;box-shadow:0 2px 5px rgba(0,0,0,0.1);max-width:400px;margin:auto}
    label{display:block;margin-top:10px}
    select,input{width:100%;padding:8px;margin-top:5px}
    .btn{margin-top:15px;padding:8px 12px;border:none;border-radius:6px;background:#007bff;color:white;cursor:pointer}
    .btn:hover{background:#0056b3}
  </style>
</head>
<body>
  <div class="form-box">
    <h2>ویرایش سفارش #<?= $order['id'] ?></h2>
    <form method="post">
      <label>وضعیت سفارش:</label>
      <select name="status">
        <option value="در حال پردازش" <?= $order['status']=="در حال پردازش"?"selected":"" ?>>در حال پردازش</option>
        <option value="تحویل به پست شده" <?= $order['status']=="تحویل به پست شده"?"selected":"" ?>>تحویل به پست شده</option>
      </select>

      <label>کد پیگیری پست:</label>
      <input type="text" name="post_tracking" value="<?= e($order['post_tracking'] ?? '') ?>">

      <button class="btn">ثبت تغییرات</button>
    </form>
  </div>
</body>
</html>
