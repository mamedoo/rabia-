<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>اسکرول افقی با دراگ و انیمیشن</title>
<style>
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }

  body {
    background: #f4f4f4;
    padding: 50px;
    font-family: sans-serif;
  }

  .scroll-container {
    display: flex;
    flex-wrap: nowrap; /* مهم: آیتم‌ها در یک خط بمانند */
    overflow-x: auto;
    gap: 16px;
    cursor: grab;
    scroll-behavior: smooth;
    user-select: none;
    border: 1px solid #ddd;
    border-radius: 10px;
    padding: 10px;
    max-width: 90%; /* کانتینر به اندازه والد */
    margin: auto;
    user-select: none;  }

  .scroll-container::-webkit-scrollbar {
    display: none;
  }

  .card {
    background: white;
    padding: 20px 30px;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    opacity: 0;
    transform: scale(0.8);
    transition: opacity 0.6s ease, transform 0.6s ease;
    flex: 0 0 auto; /* کارت‌ها اندازه خودشان را حفظ کنند */
    white-space: nowrap; /* متن در یک خط بماند */
    font-size: 18px;
    font-weight: bold;
  }

  .card.show {
    opacity: 1;
    transform: scale(1);
  }
</style>
</head>
<body>

<div class="scroll-container" id="scrollContainer">
  <div class="card">کارت کوتاه</div>
  <div class="card">کارت طولانی‌تر با متن بیشتر</div>
  <div class="card">کارت</div>
  <div class="card">کارت با محتوای طولانی و توضیحات بیشتر</div>
  <div class="card">کارت ۵</div>
  <div class="card">کارت خیلی طولانی برای تست</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const cards = document.querySelectorAll('.card');

  // نمایش کارت‌ها هنگام ورود به ویو
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('show');
      }
    });
  }, { threshold: 0.4 });

  cards.forEach(card => observer.observe(card));

  // دراگ موس برای اسکرول افقی
  const scrollContainer = document.getElementById('scrollContainer');
  let isDown = false;
  let startX;
  let scrollLeft;

  scrollContainer.addEventListener('mousedown', (e) => {
    isDown = true;
    scrollContainer.style.cursor = 'grabbing';
    startX = e.pageX - scrollContainer.offsetLeft;
    scrollLeft = scrollContainer.scrollLeft;
  });

  scrollContainer.addEventListener('mouseleave', () => {
    isDown = false;
    scrollContainer.style.cursor = 'grab';
  });

  scrollContainer.addEventListener('mouseup', () => {
    isDown = false;
    scrollContainer.style.cursor = 'grab';
  });

  scrollContainer.addEventListener('mousemove', (e) => {
    if (!isDown) return;
    e.preventDefault();
    const x = e.pageX - scrollContainer.offsetLeft;
    const walk = (x - startX) * 2; // سرعت حرکت
    scrollContainer.scrollLeft = scrollLeft - walk;
  });
});
</script>

</body>
</html>
