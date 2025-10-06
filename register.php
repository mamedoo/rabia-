<?php

require "config.php";
require "auth.php";

$error = null; $ok = null;
if($_SERVER['REQUEST_METHOD']==='POST'){
  $username = trim($_POST['username'] ?? '');
  $email    = trim($_POST['email'] ?? '');
  $pass     = $_POST['password'] ?? '';
  $pass2    = $_POST['password2'] ?? '';

  if(!$username || !$email || !$pass) $error = "همه فیلدها الزامی است.";
  elseif($pass !== $pass2) $error = "تکرار گذرواژه صحیح نیست.";
  else {
    try{
      $hash = password_hash($pass, PASSWORD_DEFAULT);
      $stmt = $conn->prepare("INSERT INTO users (username,email,password) VALUES (?,?,?)");
      $stmt->bind_param("sss", $username, $email, $hash);
      $stmt->execute();
      $ok = "ثبت‌نام با موفقیت انجام شد. حالا وارد شوید.";
    } catch(Throwable $e){
      $error = "نام کاربری/ایمیل تکراری است.";
    }
  }
}
?>
<!doctype html><html lang="fa" dir="rtl"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>ثبت‌نام</title>
<link rel="stylesheet" href="styles/log-in.css">
<script src="script.js" defer></script>
<style>


</style>
</head>
<body>
<div class="loader-wrapper">
  <div class="loader">
    <img src="images/greenrabia.png" alt="">
  </div>
</div>

<script>
  setTimeout(function() {
  document.querySelector('.loader img').style.transform = 'scale(1)';
}, 500);

  setTimeout(() => {
    document.querySelector('.loader').style.transform = 'scale(0)';
  }, 700); // ۳۰۰۰ میلی‌ثانیه = ۳ ثانی 
  setTimeout(() => {
    document.querySelector('.loader-wrapper').style.display = 'none';
  }, 900); // ۳۰۰۰ میلی‌ثانیه = ۳ ثانی 
 </script>


<main class="container">
  <div class="wrapper">
    <form method="post" class="form">
      <p class="user-title">نام کاربری</p>
        <input  id="user-username" name="username" required class="user-input">

      <p class="user-title">ایمیل</p>
        <input type="email" name="email"class="user-input"  required autofocus >
<div>
      <p class="user-title">گذرواژه</p>
        <input type="password" id="user-password" name="password"class="pass-input"  required>
</div>
      <p class="user-title">تکرار گذرواژه</p>
        <input type="password" id="user-password" name="password2"class="pass-input"  required>

      <?php if($error): ?><div style="color:#ff6b6b"><?= e($error) ?></div><?php endif; ?>
      <?php if($ok): ?><div style="color:#22c55e"><?= e($ok) ?></div><?php endif; ?>
<a href="login.php">
         <div class="login-button">
      
<input type="submit" id="log-in" name="login" value="ورود" class="log-button">
    </div>
    </a>
    </form>
  </div>
</main>

  <a href="login.php" class="a-bgutton" ><button class="log-dfin">ورود</button></a>
  <a href="index.php" class="a-bgutfton"><button class="log-dfgin">خانه</button></a>
</body></html>
