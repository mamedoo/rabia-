<?php
require "config.php";
require "auth.php";


$error = null;
if($_SERVER['REQUEST_METHOD']==='POST'){
  $username = trim($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';

  if(!$username || !$password){
    $error = "نام کاربری و گذرواژه الزامی است.";
  } else {
    $stmt = $conn->prepare("SELECT * FROM users WHERE username=? OR email=? LIMIT 1");
    $stmt->bind_param("ss", $username, $username);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if($user && password_verify($password, $user['password'])){
      $_SESSION['user_id'] = $user['id'];
      $_SESSION['username'] = $user['username'];
      $_SESSION['role'] = $user['role'];

      // ادمین → پنل مدیریت
      if ($user['role']==='admin') {
        header("Location: admin/dashboard.php");
      } else {
        header("Location: index.php");
      }
      exit;
    } else {
      $error = "اطلاعات ورود نادرست است.";
    }
  }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RABIA LOGIN</title>
    <link rel="stylesheet" href="styles/log-in.css">
    <style>
      @media screen and (max-width: 600px){
         .wrapper{
    width: 300px;
    height:550px;
 }
 .form{
    padding: 50px 35px 35px 35px;

 }
      }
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

  <header>
    <div class="header-holder">
      <main>
        <div class="container">
          <div class="wrapper">
            <div class="form">
              <form method="post" action="login.php" class="form">
                <div class="form-title">
                  <h1>فرم ورود</h1>
                </div>

                <div>
                  <p class="user-title">ایمیل / نام کاربری</p>
                  <input type="text" id="user-username" name="username" class="user-input" required autofocus >
                  <span id="email-error">ایمیل وارد شده صحیح نمی‌باشد.</span>
                </div>

                <script>
                  const emailInput = document.getElementById('user-username');
                  const errorSpan = document.getElementById('email-error');
                  emailInput.addEventListener('input', function () {
                    if (emailInput.validity.typeMismatch) {
                      errorSpan.style.display = 'inline';
                    } else {
                      errorSpan.style.display = 'none';
                    }
                  });
                </script>

                <div>
                  <p class="user-title">گذرواژه</p>
                  <input type="password" id="user-password" name="password" class="pass-input" placeholder="Password" required>
                </div>

                <?php if(!empty($error)): ?>
                  <div class="login-error" style="color:#ff6b6b;margin:8px 0"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <div class="login-button">
                  <button type="submit" id="log-in" name="login" class="log-button" style="border:none;">ورود</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </main>
    </div>
  </header>
    <a href="register.php" class="a-bgutton" ><button class="log-dfin">ثبت نام</button></a>
  <a href="index.php" class="a-bgutfton"><button class="log-dfgin">خانه</button></a>
</body>
</html>
