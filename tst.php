<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>اسکرول با اسکیل آیتم وسط</title>
<style>
body {
    font-family: sans-serif;
    margin: 0;
    padding: 0;
    background: #fafafa;
    user-select: none;
}
.scroll-container {
    display: flex;
    overflow-x: auto;
    scroll-snap-type: x mandatory;
    gap: 10px;
padding: 20px calc(50% - 100px);
    scroll-behavior: smooth;
    -webkit-overflow-scrolling: touch;
    cursor: grab;
}
.scroll-container::-webkit-scrollbar {
    display: none;
}
.product {
    flex: 0 0 auto;
    width: 200px;
    height: 150px;
    background: #3A6047;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    border-radius: 10px;
    scroll-snap-align: center;
    transition: transform 0.3s;
}
.product.active {
    transform: scale(1.25);
    z-index: 10;
}
</style>
</head>
<body>

<div class="scroll-container" id="slider">
    <div class="product">محصول 1</div>
    <div class="product">محصول 2</div>
    <div class="product">محصول 3</div>
    <div class="product">محصول 4</div>
    <div class="product">محصول 5</div>
    <div class="product">محصول 6</div>
    <div class="product">محصول 7</div>
</div>

<script>
const slider = document.querySelector('#slider');
const products = document.querySelectorAll('.product');

function updateScale() {
    const sliderCenter = slider.offsetWidth / 2;
    let closest = null;
    let closestDistance = Infinity;

    products.forEach(product => {
        const rect = product.getBoundingClientRect();
        const productCenter = rect.left + rect.width / 2;
        const distance = Math.abs(sliderCenter - (productCenter - slider.getBoundingClientRect().left));

        if (distance < closestDistance) {
            closestDistance = distance;
            closest = product;
        }
    });

    products.forEach(product => product.classList.remove('active'));
    if (closest) closest.classList.add('active');
}

slider.addEventListener('scroll', updateScale);
window.addEventListener('resize', updateScale);
updateScale();

// درگ با موس
let isDown = false;
let startX;
let scrollLeft;

slider.addEventListener('mousedown', (e) => {
    isDown = true;
    startX = e.pageX - slider.offsetLeft;
    scrollLeft = slider.scrollLeft;
    slider.style.cursor = 'grabbing';
});

slider.addEventListener('mouseleave', () => {
    isDown = false;
    slider.style.cursor = 'grab';
});

slider.addEventListener('mouseup', () => {
    isDown = false;
    slider.style.cursor = 'grab';
});

slider.addEventListener('mousemove', (e) => {
    if(!isDown) return;
    e.preventDefault();
    const x = e.pageX - slider.offsetLeft;
    const walk = (x - startX);
    slider.scrollLeft = scrollLeft - walk;
});

// لمس موبایل
slider.addEventListener('touchstart', (e) => {
    startX = e.touches[0].pageX;
    scrollLeft = slider.scrollLeft;
}, false);

slider.addEventListener('touchmove', (e) => {
    const x = e.touches[0].pageX;
    const walk = (x - startX);
    slider.scrollLeft = scrollLeft - walk;
}, false);
</script>

</body>
</html>
