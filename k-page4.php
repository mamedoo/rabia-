<?php require "config.php"; require "auth.php";
 ?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RABIA</title>
    <link rel="stylesheet" href="styles/app.css">
    <link rel="stylesheet" href="styles/pages.css">
    <link rel="icon" href="images/icon.jpg" type="img/jpg">
    <script src="script.js" defer></script>

    <style>
      

      .head-title a{
    color: inherit;
    text-decoration: none;
      }
.a-button{
  opacity: 1;
  visibility: visible;
}
div:has(input[id="next"]:checked) img{
    content: url("images/pages/shoe1slide.png");
}

    </style>
</head>
<body>
      <div class="loader-wrapper">
  <div class="loader">
    <img src="images/greenrabia.png" alt="">
  </div>
</div>
<div class="more-disc-menu">
  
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
      <div class="menu-test">
        <div class="menu-closemenu">
        <input type="checkbox" id="menu" hidden>

<label for="menu" >
                   <svg   xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="close-menu-icon">
  <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
</svg>

</label>
</div>

<div class="menu-as" id="menu-firstchi" onclick="window.location.href='index.php'">

<a href="index.php">خانه</a>
<svg xmlns="http://www.w3.org/2000/svg" id="lux-icon"  1em;vertical-align: middle;fill: currentColor;overflow: hidden;" viewBox="0 0 1024 1024" version="1.1"><path fill="#59c08dff" d="M426.666667 938.666667a42.666667 42.666667 0 0 1-42.666667 42.666666H149.205333A106.538667 106.538667 0 0 1 42.666667 874.517333v-362.666666c0-47.744 27.328-106.816 63.786666-137.792L484.352 52.821333a42.666667 42.666667 0 0 1 55.253333 0L917.546667 374.058667c36.48 31.061333 63.786667 89.984 63.786666 137.813333v362.666667A106.624 106.624 0 0 1 874.645333 981.333333H640a42.666667 42.666667 0 0 1-42.666667-42.666666V682.666667h-170.666666v256z m447.978666-42.666667A21.290667 21.290667 0 0 0 896 874.517333v-362.666666c0-22.784-16.277333-57.941333-33.706667-72.768L512 141.333333 161.706667 439.082667C144.341333 453.845333 128 489.152 128 511.850667v362.666666A21.205333 21.205333 0 0 0 149.205333 896H341.333333V640a42.666667 42.666667 0 0 1 42.666667-42.666667h256a42.666667 42.666667 0 0 1 42.666667 42.666667v256h191.978666z"/></svg>
</div>
<div class="menu-as" onclick="window.location.href='luxaryshoes.php'">

<a href="luxaryshoes.php">کفش مجلسی</a>
<svg id="lux-icon" xmlns="http://www.w3.org/2000/svg"  vertical-align: middle;fill: currentColor;overflow: hidden;" viewBox="0 0 1024 1024" version="1.1"><path d="M908.67 767.03c-31.3-18.17-73.2-29.28-103.48-42.91-27.76-12.11-55.02-24.73-82.28-36.85-187.28 97.93-231.2-41.4-324.58-277.13-61.08-154.47-131.25-211.51-172.64-232.21-17.16-8.58-35.34-1.51-48.46 12.62-13.63 14.64-26.25 27.76-47.96 53C54.55 332.4 91.4 404.59 91.4 404.59S220.63 501 278.17 541.39c47.96 22.71 90.36 86.32 119.64 173.65 24.23 72.69 87.33 126.2 163.55 134.78 71.68 8.08 146.89 0 218.58-3.53 48.96-2.53 101.97 1.51 146.39-23.73 5.55-3.03 10.6-8.07 12.11-14.13 6.06-20.2-16.14-33.82-29.77-41.4z" fill="#59c08dff"/><path d="M629.51 871.53c-23.72 0-46.94-1.01-70.16-3.53-82.28-9.59-152.45-67.14-179.2-147.4-27.77-83.8-68.15-142.86-109.54-162.55l-2.53-1.51C210.54 516.66 81.81 420.24 80.8 419.23l-4.04-3.03-2.02-4.04c-1.52-3.53-41.4-83.79 40.38-181.22 16.66-19.68 28.27-32.31 38.87-43.41 3.03-3.53 6.57-7.07 9.59-10.6 20.19-21.71 47.45-28.27 70.67-16.66C283.22 185 354.4 247.6 415.48 402.57l12.62 32.31c54.01 136.8 92.88 235.23 155.98 258.96 32.81 12.11 75.22 4.54 129.74-23.73l8.07-4.03 8.08 3.53c27.26 12.62 55.02 24.73 82.28 36.85 11.11 5.05 23.72 9.59 37.35 14.64 23.22 8.58 47.45 17.16 68.15 29.28 13.63 7.57 49.47 28.27 38.36 62.59-3.03 10.09-10.6 19.18-20.7 24.73-40.38 22.72-84.3 24.23-127.21 25.24-9.09 0.51-18.17 0.51-27.26 1.01-14.64 1.01-29.28 1.51-43.92 2.52-35.32 2.53-71.67 5.06-107.51 5.06z m-341.74-347.3c50.98 24.73 96.42 90.36 127.71 183.75 22.21 66.63 80.26 114.58 147.9 122.16 55.53 6.56 114.08 2.53 171.13-1.01 15.14-1.01 29.78-2.02 44.42-2.53 9.09-0.51 18.68-0.51 28.27-1.01 39.88-1.01 77.74-2.02 110.05-20.2 2.02-1.01 3.53-2.52 3.53-3.53 0.51-2.02-1.51-7.07-21.71-18.67-18.17-10.1-40.38-18.68-62.59-26.76-14.13-5.05-27.26-10.1-39.37-15.65l-74.2-33.32c-61.08 30.29-109.54 37.35-151.94 21.2-79.26-29.28-120.65-134.78-177.69-280.16l-12.62-32.31C320.08 264.75 251.93 211.75 216.6 194.08c-11.61-6.06-22.72 5.05-26.25 8.58s-6.56 7.07-10.1 10.6c-10.6 11.11-21.2 22.72-37.35 41.9-57.04 68.14-42.4 122.66-36.85 136.8 22.2 16.16 129.72 96.43 181.72 132.27z" fill="#609e6dff"/><path d="M132.29 841.74h21.7C138.85 553 192.86 544.42 192.86 544.42c24.23-13.63 47.96-16.16 70.68-9.08 2.02 0.5 3.53-2.02 1.51-3.53-54.51-38.37-146.89-107.02-168.1-122.67-1.52-1.01-3.53 0.51-3.03 2.02 70.17 227.65 38.37 430.58 38.37 430.58z" fill="#84dba1ff"/><path d="M174.19 860.42h-63.6l3.53-21.71c0.51-2.02 29.78-201.92-37.36-422.52-2.52-8.58 0.51-17.67 7.57-22.71 7.07-5.05 16.66-5.05 24.23 0.5 25.75 19.18 114.59 84.81 168.1 122.67 8.08 6.06 11.11 16.66 6.56 25.75-4.54 9.08-14.64 13.63-24.23 10.6-18.68-5.55-37.36-3.03-56.54 7.57l-3.03 1.52c-5.56 6.06-38.37 49.97-26.25 278.14l1.02 20.19z m-48.47-407.37c11.11 44.93 19.19 87.83 24.23 128.22 8.07-28.77 19.69-48.97 36.85-54.52 8.58-4.55 17.16-8.08 25.75-10.6-29.78-21.2-61.58-44.42-86.83-63.1z" fill="#00835154"/></svg>
</div>
<div class="menu-as" onclick="window.location.href='sportshoes.php'">

<a href="sportshoes.php">کتونی</a>
<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" id="_x31_0" x="0px" y="0px" viewBox="0 0 512 512" style="width: 32px; height: 32px; opacity: 1;" xml:space="preserve">
<style type="text/css">
	.st0{fill:#374149;}
</style>
<g>
	<path class="st0" d="M497.562,179.152c-4.219-10.457-12.965-16.702-23.383-16.702c-8.629,0-17.378,4.374-23.422,11.695   c-28.672,34.714-54.164,52.328-75.797,52.328c-21.512,0-38.054-17.297-52.649-32.566c-0.117-0.122-0.238-0.238-0.359-0.359   l-0.039-0.039c-8.461-8.848-16.238-16.805-24.488-21.16c-1.031-0.57-2.066-1.098-3.114-1.555l25.414-17.328   c2.226-1.434,5.05-1.633,7.438-0.637l31.695,21.157l0.715,0.394c2.226,1.074,3.777,3.062,4.293,5.449   c0.515,2.426-0.078,4.89-1.629,6.762l-12.29,14.754l4.574,3.816l4.446,3.711l0.004,0.004l0,0l0.121,0.102l12.289-14.754   c3.938-4.73,5.45-10.894,4.176-16.898c-1.274-5.886-5.05-10.777-10.379-13.48l-31.773-21.195l-0.715-0.398   c-6.203-2.981-13.68-2.543-19.566,1.312l-39.485,26.922c-5.37,1.43-11.054,3.699-17.3,6.601l-1.512-1.152   c-2.266-1.711-5.008-2.586-7.914-2.586c-4.371,0-8.629,2.148-11.332,5.766c-2.144,2.902-3.019,6.324-2.781,9.625   c-4.059,2.027-8.391,4.172-13.004,6.442l-3.383-2.508c-2.305-1.707-5.046-2.582-7.953-2.582c-4.371,0-8.629,2.145-11.293,5.766   c-2.426,3.262-3.262,7.238-2.626,10.895c-4.133,1.75-8.43,3.538-12.961,5.328l-3.621-2.664c-2.305-1.707-5.051-2.582-7.914-2.582   c-4.414,0-8.668,2.145-11.332,5.766c-2.027,2.742-2.942,5.922-2.824,9.023c-4.969,1.711-10.141,3.462-15.547,5.172l-0.836-0.637   c-2.304-1.71-5.05-2.586-7.914-2.586c-4.414,0-8.668,2.148-11.332,5.766c-0.914,1.234-1.59,2.547-2.066,3.938   c-18.414,5.129-39.09,10.023-62.434,14.515c-13.879,2.664-25.45,6.242-34.477,10.578c-10.699,5.207-16.863,16.184-15.668,27.996   c0.199,1.946,0.594,3.817,1.153,5.606l-0.078-0.039c-1.114,2.543-10.738,25.332-4.734,40.84   c7.199,18.73,63.906,38.93,171.434,38.93h314.625c6.008,0,11.891-2.504,16.106-6.879c4.176-4.335,6.324-9.941,6.125-15.546v-35.156   h-0.675C516.449,265.566,507.542,203.726,497.562,179.152z M18.222,306.961c2.426,1.551,5.168,2.742,8.114,3.5   c28.671,7.394,74.957,16.145,132.5,16.145H494.34v22.984c0.078,2.028-0.997,3.5-1.668,4.176c-1.234,1.274-2.946,2.027-4.657,2.027   H173.39c-110.195,0-153.34-21.074-156.602-28.71C14.922,322.191,16.195,314,18.222,306.961z M474.179,178.355   c3.938,0,6.84,2.309,8.668,6.801c9.227,22.668,17.379,79.891,11.137,125.543H158.836c-25.473,0-48.641-1.75-68.95-4.367   c-1.57-6.066-2.394-11.668-2.664-16.774l1.114,5.801c98.586-18.941,154.535-46.289,191.55-64.382   c17.473-8.543,30.426-14.825,40.473-16.321c14.262,14.051,31.656,27.723,54.602,27.723c26.961,0,55.793-19.008,88.082-58.098   C466.027,180.625,470.32,178.355,474.179,178.355z M79.66,259.121c-3.226,8.914-6.074,22.786-3.313,40.497   c0.238,1.633,0.461,3.25,0.793,4.949c-18.664-2.863-34.434-6.316-46.828-9.496c-7.476-1.91-8.672-8.351-8.867-10.301   c-0.398-4.054,1.153-9.344,6.797-12.086c7.754-3.738,18.016-6.879,30.5-9.266C65.941,262.027,72.941,260.594,79.66,259.121z    M313.66,207.93c-10.129,2.668-22.054,8.465-37.262,15.902c-34.715,16.965-86.313,42.141-174.586,60.68   c-4.808,1.004-9.66,1.996-14.687,2.953c-0.023-1.027-0.02-2.019-0.004-3.008l0.942-10.648c1.57-9.238,4.625-15.402,6.094-17.946   h0.019c10.059-2.347,19.524-4.812,28.512-7.278c0.039,0.039,0.039,0.039,0.078,0.078l17.258,12.844   c2.309,1.711,5.05,2.625,7.914,2.625c4.414,0,8.671-2.187,11.335-5.766c4.61-6.203,3.5-14.914-2.507-19.367l-0.555-0.438   l-0.144-0.176c3.242-1.07,6.406-2.175,9.488-3.242l12.926,9.621c2.305,1.711,5.051,2.625,7.91,2.625   c4.414,0,8.672-2.187,11.336-5.766c4.234-5.687,3.617-13.453-1.133-18.164c-0.062-0.066-0.086-0.152-0.153-0.218   c3.051-1.309,6.028-2.578,8.879-3.848l11.614,8.633c2.305,1.707,5.05,2.622,7.91,2.622c4.418,0,8.672-2.184,11.336-5.805   c4.114-5.496,3.614-13.02-0.82-17.738c-0.39-0.446-0.786-0.89-1.242-1.293c2.887-1.422,5.656-2.809,8.305-4.153l12.965,9.625   c2.305,1.707,5.051,2.626,7.914,2.626c4.414,0,8.629-2.188,11.332-5.809c4.613-6.164,3.5-14.871-2.504-19.324l-0.726-0.551   L271.195,188c4.785-1.816,8.984-3.004,12.781-3.238h0.52c7.039,0,16.382,9.782,26.324,20.16c0.824,0.825,1.633,1.684,2.473,2.543   L313.66,207.93z M153.546,254.074c-1.062,1.422-2.621,2.316-4.25,2.656c-0.086,0.02-0.164,0.047-0.246,0.058   c-1.664,0.286-3.382-0.011-4.73-1.007l-13.004-9.661l-4.254-3.183c-2.863-2.106-3.301-6.282-1.074-9.344   c1.351-1.789,3.457-2.863,5.606-2.863c1.312,0,2.586,0.398,3.621,1.191l12.406,9.227l4.89,3.617   C155.336,246.875,155.812,251.051,153.546,254.074z M163.367,219c0.238-0.758,0.598-1.473,1.074-2.148   c1.352-1.79,3.418-2.864,5.606-2.864c1.313,0,2.586,0.398,3.622,1.192l15.109,11.214l2.188,1.633   c2.824,2.106,3.262,6.282,1.035,9.305c-1.059,1.422-2.622,2.32-4.254,2.66c-0.082,0.016-0.16,0.043-0.242,0.059   c-1.661,0.285-3.383-0.016-4.731-1.012l-9.187-6.797l-8.11-6.047C163.25,224.566,162.492,221.621,163.367,219z M202.894,200.11   c1.351-1.79,3.422-2.863,5.566-2.863c1.351,0,2.625,0.398,3.66,1.195l0.317,0.238l14.398,10.734l2.542,1.87   c2.863,2.106,3.301,6.282,1.074,9.305c-1.058,1.422-2.617,2.317-4.25,2.661c-0.082,0.015-0.164,0.042-0.246,0.058   c-1.66,0.285-3.383-0.016-4.73-1.008l-8.43-6.246l-8.867-6.602c-1.828-1.351-2.664-3.578-2.426-5.766   C201.621,202.457,202.102,201.222,202.894,200.11z M240.515,184.84c0.195-0.516,0.477-0.996,0.832-1.473   c1.356-1.789,3.422-2.863,5.566-2.863c0.598,0,1.195,0.082,1.75,0.238c0.679,0.199,1.355,0.519,1.91,0.957l12.887,9.582   l4.371,3.262c2.863,2.106,3.301,6.281,1.035,9.305c-1.031,1.414-2.578,2.301-4.203,2.648c-0.102,0.02-0.195,0.051-0.297,0.07   c-1.661,0.282-3.383-0.015-4.727-1.008l-10.058-7.476l-7.199-5.367C239.996,190.926,239.281,187.621,240.515,184.84z" style="fill: rgb(48, 178, 127);"/>
</g>
</svg>
</div>
<div class="menu-as" id="womenbag">

<a href="womensbag.php">کیف های زنانه </a>
<svg id="lux-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="#39916cff" >
  <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
</svg>
</div>
<div class="menu-as" onclick="window.location.href='scarf.php'">

<a href="scarf.php">شال</a>
<svg id="lux-icon" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" fill="#39916cff" height="800px" width="800px" version="1.1" id="Layer_1" viewBox="0 0 512.004 512.004" xml:space="preserve">
<g>
	<g>
		<g>
			<path d="M480.118,268.015l-36.207-36.207c-0.009-0.009-0.017-0.009-0.026-0.017L214.629,2.517C213.076,0.956,210.943,0,208.579,0     h-45.047l10.47,31.437c1.024,3.063,0.23,6.443-2.057,8.73L160.912,51.2l11.034,11.034c3.337,3.337,3.337,8.73,0,12.066     l-11.034,11.034l11.034,11.034c3.337,3.337,3.337,8.73,0,12.066l-11.034,11.034l11.034,11.034c3.337,3.336,3.337,8.73,0,12.066     L160.912,153.6l11.034,11.034c3.337,3.337,3.337,8.73,0,12.066l-11.034,11.034l11.034,11.034c3.337,3.336,3.337,8.73,0,12.066     l-11.034,11.034l11.034,11.034c3.337,3.337,3.337,8.73,0,12.066L160.912,256l11.034,11.034c3.337,3.336,3.337,8.73,0,12.066     l-11.034,11.034l11.034,11.034c3.337,3.337,3.337,8.73,0,12.066l-11.034,11.034l11.034,11.034c3.337,3.336,3.337,8.73,0,12.066     L160.912,358.4l11.034,11.034c3.337,3.337,3.337,8.73,0,12.066l-11.034,11.034l11.034,11.034c3.337,3.336,3.337,8.73,0,12.066     l-13.329,13.346l7.475,22.426c-0.034,0.299-0.179,0.555-0.179,0.862v51.2c0,4.719,3.814,8.533,8.533,8.533     s8.533-3.814,8.533-8.533V460.8h17.067v42.667c0,4.719,3.814,8.533,8.533,8.533s8.533-3.814,8.533-8.533v-51.2V270.498     l94.054,94.063l36.207,36.198c1.664,1.664,3.849,2.5,6.033,2.5c2.185,0,4.361-0.836,6.033-2.5c3.328-3.337,3.328-8.738,0-12.066     l-30.165-30.165l12.066-12.066l30.174,30.165c1.664,1.664,3.849,2.5,6.033,2.5s4.361-0.836,6.033-2.5     c3.328-3.337,3.328-8.738,0-12.066l-30.174-30.165l12.075-12.083l30.165,30.182c1.664,1.664,3.849,2.5,6.033,2.5     c2.185,0,4.369-0.836,6.033-2.5c3.336-3.337,3.336-8.738,0-12.066l-30.165-30.182l12.066-12.066l30.165,30.174     c1.664,1.673,3.849,2.5,6.033,2.5c2.185,0,4.369-0.828,6.033-2.5c3.336-3.328,3.336-8.73,0-12.066l-36.198-36.207     c-2.142-2.142-5.12-2.756-7.868-2.142v-13.406h-17.067c-4.719,0-8.533-3.814-8.533-8.533v-17.067h-17.067     c-4.719,0-8.533-3.814-8.533-8.533v-17.067h-17.067c-4.719,0-8.533-3.814-8.533-8.533v-17.067h-17.067     c-4.719,0-8.533-3.814-8.533-8.533v-17.067h-17.067c-4.719,0-8.533-3.814-8.533-8.533v-17.067h-17.058     c-4.719,0-8.533-3.814-8.533-8.533v-17.067h-17.075V93.867h25.609c4.719,0,8.533,3.814,8.533,8.533v17.067h17.058     c4.719,0,8.533,3.814,8.533,8.533v17.067h17.067c4.719,0,8.533,3.814,8.533,8.533v17.067h17.067c4.719,0,8.533,3.814,8.533,8.533     v17.067h17.067c4.719,0,8.533,3.814,8.533,8.533v17.067h17.067c4.719,0,8.533,3.814,8.533,8.533v17.067h17.067     c4.719,0,8.533,3.814,8.533,8.533v25.6c0,0.597-0.222,1.126-0.341,1.69l9.242-9.242l30.174,30.165     c1.664,1.672,3.849,2.5,6.033,2.5s4.369-0.828,6.033-2.5c3.337-3.328,3.337-8.73,0-12.066l-30.174-30.165l12.066-12.066     l30.174,30.165c1.673,1.673,3.849,2.5,6.033,2.5s4.369-0.828,6.033-2.5C483.455,276.753,483.455,271.352,480.118,268.015z      M242.713,187.733c4.719,0,8.533,3.814,8.533,8.533v17.067h17.067c4.719,0,8.533,3.814,8.533,8.533v17.067h17.067     c4.719,0,8.533,3.814,8.533,8.533v17.067h17.067c4.719,0,8.533,3.814,8.533,8.533v17.067h17.067c4.719,0,8.533,3.814,8.533,8.533     V332.8c0,0.538-0.179,1.024-0.307,1.528l-5.965-5.973c-2.961-2.953-7.467-3.132-10.795-0.845V307.2h-17.067     c-4.719,0-8.533-3.814-8.533-8.533V281.6h-17.067c-4.719,0-8.533-3.814-8.533-8.533V256h-17.067     c-4.719,0-8.533-3.814-8.533-8.533V230.4h-17.067c-4.719,0-8.533-3.814-8.533-8.533V204.8h-17.067v-17.067H242.713z"/>
			<path d="M156.146,31.825L145.539,0.004H95.261l10.479,31.428c1.024,3.063,0.222,6.451-2.057,8.738L92.65,51.204l11.034,11.025     c3.328,3.337,3.328,8.738,0,12.075L92.65,85.338l11.034,11.025c3.328,3.337,3.328,8.738,0,12.075L92.65,119.471l11.034,11.025     c3.328,3.336,3.328,8.738,0,12.075L92.65,153.604l11.034,11.025c3.328,3.337,3.328,8.738,0,12.075L92.65,187.738l11.034,11.025     c3.328,3.337,3.328,8.738,0,12.075L92.65,221.871l11.034,11.025c3.328,3.337,3.328,8.738,0,12.075L92.65,256.004l11.034,11.025     c3.328,3.337,3.328,8.738,0,12.075L92.65,290.138l11.034,11.025c3.328,3.337,3.328,8.738,0,12.075L92.65,324.271l11.034,11.025     c3.328,3.336,3.328,8.738,0,12.075L92.65,358.404l11.034,11.025c3.328,3.337,3.328,8.738,0,12.075L92.65,392.538l11.034,11.025     c3.328,3.337,3.328,8.738,0,12.075l-13.184,13.175l7.723,20.608c-0.324,0.896-0.572,1.826-0.572,2.85v51.2     c0,4.71,3.814,8.533,8.533,8.533c4.71,0,8.533-3.823,8.533-8.533v-42.667h17.067v42.667c0,4.71,3.814,8.533,8.533,8.533     c4.71,0,8.533-3.823,8.533-8.533v-42.667h2.381l-2.381-7.159v-1.374c0-2.33-0.947-4.42-2.449-5.956l-5.649-16.947     c-1.024-3.063-0.222-6.451,2.065-8.738l11.025-11.025l-11.025-11.034c-3.336-3.336-3.336-8.738,0-12.075l11.025-11.025     l-11.025-11.034c-3.336-3.337-3.336-8.738,0-12.075l11.025-11.025l-11.025-11.034c-3.336-3.337-3.336-8.738,0-12.075     l11.025-11.025l-11.025-11.034c-3.336-3.337-3.336-8.738,0-12.075l11.025-11.025l-11.025-11.034     c-3.336-3.337-3.336-8.738,0-12.075l11.025-11.025l-11.025-11.034c-3.336-3.336-3.336-8.738,0-12.075l11.025-11.025     l-11.025-11.034c-3.336-3.337-3.336-8.738,0-12.075l11.025-11.025l-11.025-11.034c-3.336-3.337-3.336-8.738,0-12.075     l11.025-11.025l-11.025-11.034c-3.336-3.337-3.336-8.738,0-12.075l11.025-11.025l-11.025-11.034     c-3.336-3.337-3.336-8.738,0-12.075l11.025-11.025l-11.025-11.034c-3.336-3.337-3.336-8.738,0-12.075L156.146,31.825z"/>
			<path d="M87.879,31.825L77.273,0.004H37.917c-4.719,0-8.533,3.814-8.533,8.533v443.733v51.2c0,4.71,3.814,8.533,8.533,8.533     c4.71,0,8.533-3.823,8.533-8.533v-42.667h17.067v42.667c0,4.71,3.814,8.533,8.533,8.533c4.71,0,8.533-3.823,8.533-8.533v-42.667     h3.678l-4.241-11.324c-0.111-0.29-0.188-0.572-0.324-0.845l-7.108-18.97c-1.178-3.132-0.41-6.665,1.963-9.037l11.025-11.025     L74.55,398.571c-3.337-3.336-3.337-8.738,0-12.075l11.025-11.025L74.55,364.437c-3.337-3.337-3.337-8.738,0-12.075l11.025-11.025     L74.55,330.304c-3.337-3.337-3.337-8.738,0-12.075l11.025-11.025L74.55,296.171c-3.337-3.337-3.337-8.738,0-12.075l11.025-11.025     L74.55,262.037c-3.337-3.337-3.337-8.738,0-12.075l11.025-11.025L74.55,227.904c-3.337-3.336-3.337-8.738,0-12.075l11.025-11.025     L74.55,193.771c-3.337-3.337-3.337-8.738,0-12.075l11.025-11.025L74.55,159.637c-3.337-3.337-3.337-8.738,0-12.075l11.025-11.025     L74.55,125.504c-3.337-3.337-3.337-8.738,0-12.075l11.025-11.025L74.55,91.371c-3.337-3.337-3.337-8.738,0-12.075l11.025-11.025     L74.55,57.237c-3.337-3.337-3.337-8.738,0-12.075L87.879,31.825z"/>
		</g>
	</g>
</g>
</svg>
</div>
<div class="menu-as" onclick="window.location.href='boots.php'">

<a href="boots.php">بوت ها</a>
<svg id="lux-icon" xmlns="http://www.w3.org/2000/svg" width="800px" height="800px" viewBox="0 0 512 512"><path fill="#39916cff" d="M247.3 86.6c-30.5 8.58-50.4 30.6-50.6 58l18-5.6c2.7-18.5 20.6-31 36.6-34.8zm-206.52 1L29.2 101.4c19.15 16.1 34.3 32.5 35.25 47.5l17.96 6.8c-1.04-30.9-21.74-51.4-41.63-68.1zm150.52 86.3l13.8 136.8c5.9 44.1-74.9 48.1-82.7 5.4L104.7 197c-8.62-24.3-19.67-24.7-40.02-30.1.5 45.4-.6 85.3-12.73 125.4-11.17 36.8-14.35 71.9-12.82 93.5C72.78 392.1 243 422.5 333.6 418c43.5-2.1 133.3-16.5 155.8-20.2 2.6-10.9 1.8-27.3-34.5-34.2-64.5-11.1-112.5-25.4-169.7-64.2-14.3-7.5-57.8-56.3-68.9-143.3-10.2-.5-25.5 8.6-25 17.8zm-16.9 12.2c-18.2 4.2-35.6 5.4-52.3 5.2l18.1 122.2c3.1 21.1 48.6 16 46.9-1zm-135.23 218l-4.68 56.2c42.9 15.6 94.81 17.1 139.41 11.2l2.6-26c35.2 8.6 83.5 25.5 108.3 26.5 59.5 2.5 153.8-12.7 205.9-32l-.1-24.1c-24.4 4-110.8 17.9-156.2 20.1-91.9 4.5-253.05-24-295.23-31.9z"/></svg>
</div>
<div class="menu-as" onclick="window.location.href='sandal.php'">

<a href="sandal.php">صندل</a>
<svg xmlns="http://www.w3.org/2000/svg" id="san-icon" vertical-align: middle;overflow: hidden;" viewBox="0 0 1024 1024" version="1.1"><path fill="#39916cff" d="M216.52 661.14c150.33 0.74 300.65 3.47 450.98 4.8 66.34 0.59 110.31 1.16 176.65 0.46 20.24-0.21 18.11-0.43 38.32-1.5 28.46-1.5 61.89-8.05 73.82-37.67 14.95-37.15-13.68-68.06-48.58-75.45-26.72-5.65-33.88-2.56-61.04-2.69-72.33-0.36-122.27-0.6-194.61-0.81-142.48-0.41-284.96-0.66-427.45-0.9-20.1-0.03-40.19-0.07-60.29-0.1-23.3-0.04-47.69-1.45-69.86 6.79-15.25 5.66-29.82 16.85-30.25 34.54-0.43 17.35 11.5 32.66 24.79 42.47 26.95 19.91 63.79 25.33 96.3 28.4 10.38 0.97 20.8 1.59 31.22 1.66 17.3 0.12 17.32-26.76 0-26.88-25.18-0.17-50.72-2.78-75.1-9.21-14.07-3.71-29.27-8.66-40.32-18.55-8.2-7.35-15.03-18.31-3.05-24.8 18.62-10.09 42.32-7.6 62.96-7.56 18.19 0.04 36.38 0.07 54.56 0.1 130.9 0.22 261.79 0.45 392.69 0.79 71.51 0.19 120.63 0.41 192.14 0.71 29.45 0.13 36.5 0.27 65.95 0.45 20.24 0.12 54.49-2.53 64.81 20.25 13.86 30.59-25.01 40.23-46.62 41.47-18.43 1.06-14.52 1.29-32.97 1.53-60.31 0.76-98.25 0.31-158.56-0.16-144.94-1.14-289.86-3.56-434.79-4.74-13.91-0.11-27.81-0.21-41.72-0.28-17.28-0.08-17.3 26.79 0.02 26.88z"/><path fill="#39916cff" d="M212.61 555.71c-1.18-7.71 2.22-20.17 4.44-28.59 1.39-5.26 2.89-10.62 4.95-15.67 0.56-1.38 1.33-2.7 1.86-4.08 1.26-3.26 2.05-3.61 4.96-4.36 4.39-1.13 62.82-6.39 72.46-6.39 7.25 0 9.41 2.98 10.03 4.35 8.63 18.93 17.37 36.54 21.84 57.29 3.64 16.9 29.55 9.75 25.92-7.15-4.2-19.53-12.61-39.7-22.34-57.07-3.83-6.84-8.54-14.51-15.69-18.26-6.18-3.25-13.95-3.32-20.77-3.58-20.26-0.76-40.78 0.97-60.83 3.76-14.49 2.01-31.01 3.79-38.78 17.85-10.57 19.14-17.27 47.33-13.96 69.06 2.59 17.02 28.49 9.78 25.91-7.16zM580.48 551.67c-13.13-32.32-24.03-68.54-27.59-103.32-0.33-3.21-1.8-11.81-1.19-13.25 1-2.33 26.94-20.59 38.68-28.61 3.99-2.73 13.99-10.3 19.19-14.23a4.464 4.464 0 0 1 6.04 0.61c2.44 2.75 5.86 6.68 7.57 8.85 21.59 27.27 39.47 58.58 55.93 88.83 5.82 10.69 11.02 21.7 15.58 32.99 4.4 10.89 8.85 22.34 7.94 31.71-1.66 17.21 25.22 17.09 26.88 0 1.12-11.58-3.18-23.9-7.24-34.59a350.322 350.322 0 0 0-16.76-37.38c-17.91-34.47-38.14-68.63-62.31-99.28-5.74-7.28-12.78-17.21-22.14-20.02-11.8-3.53-25.35 6.9-34.61 12.88-13.99 9.03-27.51 18.84-40.75 28.94-10.08 7.7-18.58 13.16-19.97 26.72-2.02 19.79 3.73 41.18 8.33 60.27 5.39 22.36 11.82 44.71 20.48 66.04 6.45 15.8 32.46 8.89 25.94-7.16z"/><path fill="#39916cff" d="M674.36 454.97c34.49-19.69 70.02-37.76 106.42-53.65 13.76-6.01 53.99-21.14 61.79-23.59 0.69-0.22 1.42 0.07 1.79 0.69 4.07 6.8 29.8 48.84 28.95 50.95-0.56 0.98-13.21 10.13-17.77 13.68-12.08 9.39-24.42 18.46-36.76 27.51-33.53 24.59-67.41 48.67-101.06 73.09-13.87 10.06-0.47 33.39 13.57 23.21 37.95-27.53 76.19-54.65 113.89-82.53 10.95-8.1 21.71-16.44 32.52-24.71 7.17-5.48 15.79-11.29 20.63-18.89 6.66-10.46-0.06-23.96-4.56-33.91-6.68-14.77-15.02-29.36-25.36-41.89-8.4-10.18-17.4-13.13-30.26-11.29-15.24 2.19-29.97 7.78-44.24 13.37-45.89 17.98-90.32 40.35-133.09 64.77-15.04 8.56-1.52 31.79 13.54 23.19zM463.24 572.92c32.27-16.61 64.85-32.73 96-51.36 12.41-7.42 1.59-31.61-13.57-23.21-31.75 17.59-63.73 34.75-96 51.36-15.38 7.92-1.79 31.12 13.57 23.21z"/></svg>
</div>


<?php if (isLoggedIn()): ?>
  <div class="menu-as" onclick="window.location.href='my_orders.php'">
    <a href="user_orders.php">سفارش‌های من</a>
  </div>
<?php endif; ?>
<div class="menu-as" onclick="window.location.href='track_order.php'">
  <a href="track_order.php">پیگیری سفارشات</a>
<script>
  document.getElementById("womenbag").addEventListener("click", function() {
    window.location.href = "womensbag.php";
  });
  
</script>

</div>
<div class="menu-pic">
  <img class="menu-pipic" src="images/RABIA.jpg" alt="">
</div>
</div>

        <div class="header-holder">
          <div class="section2">
<input type="checkbox" id="menu" hidden>

<label for="menu">
                    <svg class="menu-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" >
  <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
</svg>
</label>
<?php if(isLoggedIn()): ?>
  <a href="cart.php" class="a-button"><button class="log-in" style="margin-right: 10px;">
         <svg class="buy-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" >
  <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
</svg>
  </button></a>
  <a href="logout.php" class="a-button"><button class="log-in" ">خروج</button></a>
<?php else: ?>
  <a href="login.php" class="a-button"><button class="log-in">ورود</button></a>
  <a href="register.php" class="a-button"><button class="log-in">ثبت‌نام</button></a>
<?php endif; ?>

</div>
<div class="head-title">
  <a href="index.php">
<img src="images/rabiaa.png" alt="عکس رابیا" class="title">
</a>
</div>
<div class="header-section1">
 
            <div class="search">
    <input type="text" name="search" id="user-search" placeholder="دنبال چی میگردی؟">

    <div class="search-icon">
      <input type="checkbox" id="phone-search" hidden>
      <label for="phone-search">
    <svg class="sr-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" >
  <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
</svg>
</label>

</div>
<div class="search-bg"></div>
</div>
 


</div>

    
<script>
  const searchInput = document.getElementById("user-search");
  const searchIcon = document.querySelector(".search-icon");

  function expandAndFocus() {
    if (window.innerWidth <= 768) { // فقط وقتی عرض صفحه 768 یا کمتر است
      searchInput.style.width = "120px"; // تغییر عرض
      searchInput.focus(); // فوکوس شود
      searchIcon.style.display = "none"; // مخفی شدن آیکون
    }
  }

  searchInput.addEventListener("click", expandAndFocus);
  searchIcon.addEventListener("click", expandAndFocus);
</script>




        </div>
        <div class="category-header">
          <div class="category">
      

<h4 class="catgr-word">دسته بندی کالا ها</h4>
      <svg class="category-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
  <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
  <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />
</svg>
          </div>
          <div class="categoryoption">
            <a href="luxaryshoes.php">کفش مجلسی</a>
            </div>
          <div class="categoryoption">
<a href="sportshoes.php">کتونی</a>
          </div>
          <div class="categoryoption">
<a href="womensbag.php">کیف های زنانه</a>
          </div>
          <div class="categoryoption">
<a href="sandal.php">صندل</a>
          </div>
          <div class="categoryoption">
<a href="boots.php">بوت ها</a>
          </div>
          <div class="categoryoption">
<a href="scarf.php">شال</a>
          </div>


        </div>
        <div class="phonesearchmenu">
  <!-- <input type="text" id="user-search" class="phone-input"> -->
</div>
    </header>

    <main>
    <div class="product-image">
      <div class="img-pr">
        
  <img id="mainImage" src="images/products/sportshoes/p-4/pg-1.jpg" alt="عکس اول">
  <button class="next-btn" onclick="nextImage()"><svg class="next-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" >
  <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
</svg></button>

 </div>
<script>
  // لیست عکس‌ها
  const images = ["images/products/sportshoes/p-4/pg-1.jpg", "images/products/sportshoes/p-4/pg-2.jpg","images/products/sportshoes/p-4/pg-3.jpg"];
  let currentIndex = 0;

  function nextImage() {
    currentIndex = (currentIndex + 1) % images.length; // حلقه بین عکس‌ها
    document.getElementById("mainImage").src = images[currentIndex];
  }
   
window.addEventListener('scroll', function() {
  const box = document.querySelector('.navigatebr');
  const boxTop = box.getBoundingClientRect().top;
  const windowHeight = window.innerHeight;

  if (boxTop < windowHeight) {
    box.style.opacity = 1;
  }
});

document.addEventListener('DOMContentLoaded', () => {
  const menu = document.getElementById('menu');

  menu.addEventListener('change', () => {
    if (menu.checked) {
      document.body.style.overflow = 'hidden';
    } else {
      document.body.style.overflow = '';
    }
  });
});
const mainImage = document.getElementById("mainImage");
const nextBtn = document.querySelector(".next-btn");

// ✅ وقتی روی عکس کلیک شد، زوم از همان نقطه
mainImage.addEventListener("click", (e) => {
  // اگر در حال حاضر زوم شده است، به حالت عادی برگردد
  if (mainImage.classList.contains("zoomed")) {
    mainImage.classList.remove("zoomed");
    mainImage.style.transformOrigin = "";
    return;
  }

  const rect = mainImage.getBoundingClientRect();
  const offsetX = e.clientX - rect.left; // مختصات X کلیک داخل عکس
  const offsetY = e.clientY - rect.top;  // مختصات Y کلیک داخل عکس
  const percentX = (offsetX / rect.width) * 100;
  const percentY = (offsetY / rect.height) * 100;

  mainImage.style.transformOrigin = `${percentX}% ${percentY}%`;
  mainImage.classList.add("zoomed");
});

// ✅ خروج از زوم وقتی روی بیرون کلیک شد
document.addEventListener("click", (e) => {
  if (
    mainImage.classList.contains("zoomed") &&
    !mainImage.contains(e.target) &&
    !nextBtn.contains(e.target)
  ) {
    mainImage.classList.remove("zoomed");
    mainImage.style.transformOrigin = "";
  }
});

// ✅ وقتی روی دکمه next کلیک شد، زوم ریست شود
nextBtn.addEventListener("click", () => {
  mainImage.classList.remove("zoomed");
  mainImage.style.transformOrigin = "";
});

</script>

       
<div class="product-disc">
        <h2>کیف زنانه رابیا</h2>
        <div class="product-options">
    <h3> رنگ محصول:</h3>
    <div class="colors">
        <div class="color-option selected" data-color="قرمز" style="background:#F44336;">
          <h3>قرمز</h3>
        </div>
        <div class="color-option" data-color="آبی" style="background:#42A5F5;">
                    <h3>آبی</h3>

        </div>
        <div class="color-option" data-color="سبز" style="background:#009688;">
                    <h3>سبز</h3>

        </div>
    </div>
<script>
  
</script>

    <h3 class="choose-size"> سایز محصول:</h3>
    <div class="sizes">
        <div class="size-option selected" data-size="38">38</div>
        <!-- <div class="size-option" data-size="39">39</div> -->
        <div class="size-option" data-size="40">40</div>
    </div>

    <input type="hidden" name="selected_color" id="selected_color">
    <input type="hidden" name="selected_size" id="selected_size">
</div>


        </div>
<div class="product-disc" id="product-discription">
<h2>توضیحات محصول</h2>
<p> </p>
 <!-- <button class="more-discbtn">
  توضیحات بیشتر
</button> -->

        </div>


        
    </div>
    </div>
    
   <div class="buying-section">
        <div class="productprice">
        <h4>1,699,000 تومان</h4>
        </div>
        <!-- <div class="priceoff">
          <h4>2,099,000 تومان</h4>
          <div class="priceoff-percent">
            <h4>20%</h4>
          </div>
        </div> -->
        <div class="button">
<button class="add">
    <svg class="button-addsvg" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" >
  <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
</svg>

  افزودن به سبد خرید</button>
  </a>
</div>
    </div>

    </main>
        <div id="add-to-cart" class="center-mark">RABIA</div>
<footer>
  <div class="footer-holder">
    <div class="footer-tiitle">
<img src="images/RABIA.jpg" alt="عکس رابیا" class="foot-title">
    </div>
    <p>
      ما در رابیا هر روزه در تلاشیم تا محصولاتی با بهترین کیفیت ممکن به شما مشتریان گرامی تقدیم کنیم. تلاش هر روزه ما بر نگه داشتن قیمت محصولات در بهترین حالت ممکن است تا شما مردم عزیز بتوانید از رابیا لذت ببرید.
    </p>
    <div class="footer-links">
      <a href="aboutus.php" target="_blank">درباره ما</a>
      <a href="track_order.php" target="_blank">پیگیری سفارشات</a>
      <a href="sandal.php" target="_blank">صندل‌ها</a>
      <a href="sportshoes.php" target="_blank">کفش‌های اسپرت</a>
      <a href="womensbag.php" target="_blank">کیف‌های زنانه</a>
      <a href="luxaryshoes.php" target="_blank">کفش‌های مجلسی</a>
    </div>
    <div class="infos">
    <div class="call-infos">
<svg class="call-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
  <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
</svg>
      <a href="tel:+989135729189">
      :0913-572-9189
      </a>
    </div>
    <div class="loc-infos">
      
      <svg class="call-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
  <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
  <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
</svg>
<a href="https://www.google.com/maps?rlz=1C1GCEA_enIR1164IR1164&gs_lcrp=EgZjaHJvbWUqBwgAEAAYgAQyBwgAEAAYgAQyCggBEEUYFhgeGDkyCAgCEAAYFhgeMggIAxAAGBYYHjIICAQQABgWGB4yCggFEAAYChgWGB4yCAgGEAAYFhgeMgoIBxAAGAoYFhgeMgoICBAAGAoYFhgeMgcICRAAGO8F0gEIOTA0OGowajeoAgCwAgA&um=1&ie=UTF-8&fb=1&gl=ir&sa=X&geocode=KXEnrEMAN7w_MZjwy_jhhH0g&daddr=JMP8%2BQP8,+Isfahan,+Isfahan+Province" target="_blank">
آدرس:اصفهان,چهارباغ بالا,چهارراه نظر,مرکز خرید آیینه شهر,رابیا
</a>
    </div>
    </div>
    <div class="footer-bottom-section">
      <a href="#">
        <img id="samandehi-logo" class="footer-title-pic" src="images/samandehi.png" alt="نماد ساماندهی">
      </a>
      <a href="#">
        <img id="enemad-logo" class="footer-title-pic" src="images/enamad.png" alt="نماد اعتماد">
      </a>
    </div>
  </div>
</footer>
 <script>
document.addEventListener("DOMContentLoaded", async function () {
  const searchInput = document.getElementById("user-search");
  if (!searchInput) { console.error("❌ input#user-search پیدا نشد"); return; }

  // اگر container نتیجه نبود، بسازش
  let resultContainer = document.querySelector(".search-res-main");
  if (!resultContainer) {
    resultContainer = document.createElement("div");
    resultContainer.className = "search-res-main";
    searchInput.insertAdjacentElement("afterend", resultContainer);
  }

  // استایل اولیه
  Object.assign(resultContainer.style, {
    borderRadius: "8px",
    boxShadow: "0 2px 8px rgba(0,0,0,0.15)",
    zIndex: "999",
    background: "#fff",
    display: "none",
    padding: "8px",
    position: "absolute" // در صورت نیاز، متناسب با لایوت خودت تغییر بده
  });

  const files = [
    'sandal.php',
    'womensbag.php',
    'sportshoes.php',
    'luxaryshoes.php',
    'scarf.php',
    'boots.php'
  ];

  // داده‌های محصولات به‌صورت آبجکت (نه نود DOM) تا سبک‌تر و امن‌تر باشه
  const allProducts = [];

  // لود همه فایل‌ها (باید روی سرور باشی، نه file://)
  for (const file of files) {
    try {
      const url = new URL(file, window.location.href); // برای resolve مسیرهای نسبی
      const res = await fetch(url);
      if (!res.ok) { console.warn("⚠️ fetch ناموفق:", file, res.status); continue; }
      const html = await res.text();

      const temp = document.createElement("div");
      temp.innerHTML = html;

      temp.querySelectorAll(".naviproduct").forEach(p => {
        const name = p.querySelector(".product-name")?.textContent?.trim() || "";
        const price = p.querySelector(".poduct-price h4")?.textContent?.trim() || "";
        const imgRel = p.querySelector(".imgholder img")?.getAttribute("src") || "";
        const linkRel = p.querySelector(".imgholder a")?.getAttribute("href") || "#";

        allProducts.push({
          name,
          price,
          img: imgRel ? new URL(imgRel, url).href : "",
          href: linkRel ? new URL(linkRel, url).href : "#"
        });
      });
    } catch (e) {
      console.error("❌ خطا در لود:", file, e);
    }
  }

  console.log("✅ تعداد محصولات:", allProducts.length, allProducts);

  // رندر نتایج
  function render(list) {
    resultContainer.innerHTML = "";
    if (!list.length) {
      const p = document.createElement("p");
      p.textContent = "محصولی یافت نشد!";
      p.style.color = "red";
      p.style.margin = "0";
      resultContainer.appendChild(p);
      return;
    }

    list.forEach(item => {
      const row = document.createElement("div");
      Object.assign(row.style, {
        display: "flex",
        alignItems: "center",
        gap: "10px",
        padding: "6px",
        borderBottom: "1px solid #eee"
      });

      const img = document.createElement("img");
      img.src = item.img || "";
      img.alt = item.name;
      Object.assign(img.style, { width: "50px", height: "50px", objectFit: "cover" });

      const info = document.createElement("div");
      const name = document.createElement("p");
      name.textContent = item.name;
      name.style.margin = "0";
      name.style.fontSize = "14px";
      const price = document.createElement("p");
      price.textContent = item.price;
      Object.assign(price.style, { margin: "0", fontSize: "13px", color: "green" });
      info.appendChild(name);
      info.appendChild(price);

      const link = document.createElement("a");
      link.href = item.href || "#";
      link.textContent = "مشاهده محصول";
      Object.assign(link.style, { marginLeft: "auto", fontSize: "12px" });

      row.appendChild(img);
      row.appendChild(info);
      row.appendChild(link);
      resultContainer.appendChild(row);
    });
  }

  // سرچ
  function onSearch() {
    const q = searchInput.value.trim().toLowerCase();
    if (!q) {
      resultContainer.style.display = "none";
      resultContainer.innerHTML = "";
      return;
    }
    const filtered = allProducts.filter(p => p.name.toLowerCase().includes(q));
    resultContainer.style.display = "block";
    render(filtered.slice(0, 30)); // نمایش حداکثر 30 نتیجه
  }

  searchInput.addEventListener("input", onSearch);
  searchInput.addEventListener("focus", () => {
    if (searchInput.value.trim()) resultContainer.style.display = "block";
  });
  searchInput.addEventListener("blur", () => {
    setTimeout(() => {
      if (!searchInput.value.trim()) resultContainer.style.display = "none";
    }, 150);
  });
});
</script>
<script>
  document.querySelectorAll('.color-option').forEach(el => {
    el.addEventListener('click', () => {
        document.querySelectorAll('.color-option').forEach(e => e.classList.remove('selected'));
        el.classList.add('selected');
        document.getElementById('selected_color').value = el.dataset.color;
    });
});

document.querySelectorAll('.size-option').forEach(el => {
    el.addEventListener('click', () => {
        document.querySelectorAll('.size-option').forEach(e => e.classList.remove('selected'));
        el.classList.add('selected');
        document.getElementById('selected_size').value = el.dataset.size;
    });
});

// ارسال به سبد خرید با AJAX یا فرم ساده


</script>

<script>
let selectedColor = "";
let selectedSize = "";

// انتخاب رنگ
document.querySelectorAll(".color-option").forEach(el => {
  el.addEventListener("click", function() {
    selectedColor = this.getAttribute("data-color");
  });
});

// انتخاب سایز
document.querySelectorAll(".size-option").forEach(el => {
  el.addEventListener("click", function() {
    selectedSize = this.getAttribute("data-size");
  });
});

// کلیک روی دکمه افزودن
document.querySelector(".add").addEventListener("click", function() {
  let fullName = "صندل";
  if (selectedColor) fullName += " " + selectedColor;
  if (selectedSize) fullName += " " + selectedSize;

  // انتقال مستقیم به cart.php
  window.location.href = `cart.php?action=add&name=${encodeURIComponent(fullName)}&price=1699000`;
});
</script>
<script>
window.addEventListener("DOMContentLoaded", () => {
  // رنگ پیش‌فرض
  let defaultColor = document.querySelector('.color-option.selected');
  if (defaultColor) {
    document.getElementById('selected_color').value = defaultColor.dataset.color;
    selectedColor = defaultColor.dataset.color; // ⚠️ اضافه کردن این خط
  }

  // سایز پیش‌فرض
  let defaultSize = document.querySelector('.size-option.selected');
  if (defaultSize) {
    document.getElementById('selected_size').value = defaultSize.dataset.size;
    selectedSize = defaultSize.dataset.size; // ⚠️ اضافه کردن این خط
  }
});

</script>
</body>
</html>