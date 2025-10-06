<?php
session_start();
if (empty($_SESSION['order_id']) || empty($_SESSION['total_price'])) {
    header("Location: cart.php");
    exit;
}
$total = $_SESSION['total_price'];
$order_id = $_SESSION['order_id'];
?>
<!doctype html>
<html lang="fa" dir="rtl">
    <link rel="stylesheet" href="styles/app.css">
        <link rel="icon" href="images/icon.jpg" type="img/jpg">

    <style>
        @font-face{
    font-family: "Dana";
    src: url("fonts/dana-medium.ttf") format("truetype");
    font-family: "Dana-light";
    src: url("fonts/dana-light.ttf") format("truetype");
}
    </style>
<head>
<meta charset="utf-8">
<title>انتخاب درگاه پرداخت</title>
<style>
    body{
        
    }
    /* .title{
        background: #3A6047;
    } */
  .contents-wrapper{
    background: #fff;
    position: relative;
    z-index: 20;
    padding:130px;
    border-radius:15px;

  }
  .titlee{
    position: fixed;
    bottom:0;
font-size:24px;
color:#fff;
  }
  .titlee::after{
    content: "";
    width: 120%;
    height: 1.7px;
    background-color: #fff;
    position: absolute;
        left: 50%;

                transform: translateX(-50%);
   bottom: 33px;
   
}
    main{
        position: relative;
        display:flex;
        align-items:center;
        justify-content:center;
        height: 100vh;
        background:#3A6047;
        background-size:autO;
    z-index: 10;
width: 100%;
    }
    main:after{


    }
    @media (max-width:768px){
  .contents-wrapper{
width:75%;
padding:25PX;
  }
        
    }
    p,h2{
        color:#3A6047;
        padding-right:12px:

        
    }
    p{
        font-weight:400;
    }

    .choose-title{
        margin-right:12px;
        margin-top:12px;
    }
    .button-img{
    width: 28px;
    height: 28px;
}
.choose-button-zarin{
    width: 155px;
    height:35px;
background-color: #f9fc75ff;
color:#000;
display:flex;
align-items:center;
gap:6px;
margin-bottom:12px;
margin-top:12px;
margin-right:12px;
border-radius:22px;
border:none;
outline:none;
transition:all 250ms ease;
padding:6px;
cursor: pointer;

}
.choose-button-zarin:hover{
    outline:2px solid rgba(246, 255, 0, 1);
 width: 157px;
    height:37px;
}
.choose-button-snapp{
    width: 155px;
    height:35px;
background-color: #fff;
border:2px solid #75affcff;
color:#000;
display:flex;
align-items:center;
gap:6px;
margin-bottom:12px;
margin-top:12px;
margin-right:12px;
border-radius:22px;
cursor: pointer;

transition:all 250ms ease;
padding:6px;
}
.choose-button-snapp:hover{
border:2px solid #fff;
background-color: #75affcff;
width: 157px;
    height:37px;
}
.choose-button:hover{
background-color: #609c75ff;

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
    <main>
 <div class="titlee">
        <h1>RABIA</h1>
    </div>
        <div class="contents-wrapper">
    <div class="choose-title">
<h2>مبلغ قابل پرداخت: <?= number_format($total) ?> تومان</h2>
<p>لطفاً یکی از درگاه‌ها را انتخاب کنید:</p>
</div>

<form action="pay_zarinpal.php" method="post">
    <input type="hidden" name="order_id" value="<?= $order_id ?>">
    
    <button type="submit" style="font-family: Dana;" class="choose-button-zarin"><img class="button-img" src="images/zarin.png" alt=""> پرداخت با زرین‌پال</button>
</form>

<form action="pay_snappay.php" method="post">
    <input type="hidden" name="order_id" value="<?= $order_id ?>">
    <button class="choose-button-snapp" type="submit"  style="    font-family: Dana;


"><img class="button-img" src="images/snappay.png" alt=""> پرداخت با اسنپ‌ پی</button>
</form>
</div>
</main>
</body>
</html>
