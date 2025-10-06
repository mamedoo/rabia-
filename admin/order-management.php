<?php
require_once __DIR__ . '/../auth.php';
requireLogin();
if (!isAdmin()) {
    echo "دسترسی غیرمجاز!";
    exit;
}

// فایل‌هایی که محصولات داخل آن‌ها هستند
$productFiles = [
    'luxaryshoes.php',
    'boots.php',
    'shall.php',
    'sportshoes.php',
    'scarf.php',
    'womensbag.php',
];

// مسیر فولدر محصولات
$productDir = __DIR__ . '/../';

// تابع حذف کامل محصول با data-id مشخص
function deleteProductFromFileByText($filePath, $productId) {
    if (!file_exists($filePath)) return false;

    $html = file_get_contents($filePath);
    $dom = new DOMDocument();
    @$dom->loadHTML('<?xml encoding="utf-8" ?>' . $html);

    $xpath = new DOMXPath($dom);
    $query = "//*[contains(concat(' ', normalize-space(@class), ' '), ' naviproduct ') and @data-id='$productId']";
    $nodes = $xpath->query($query);

    foreach ($nodes as $node) {
        $node->parentNode->removeChild($node);
    }

    $newHtml = $dom->saveHTML();
    $newHtml = preg_replace('/^<!DOCTYPE.+?>/', '', $newHtml); // حذف DOCTYPE
    $newHtml = str_replace('<?xml encoding="utf-8" ?>', '', $newHtml); // حذف header xml

    file_put_contents($filePath, $newHtml);
    return true;
}
// اگر فرم حذف محصول ارسال شده باشد
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_product'])) {
    $file = $_POST['file'] ?? '';
    $productId = $_POST['product_id'] ?? '';

    if (in_array($file, $productFiles) && preg_match('/^\w+$/', $productId)) {
        $filePath = $productDir . $file;
        $success = deleteProductFromFileByText($filePath, $productId);
        if ($success) {
            header('Location: ' . $_SERVER['PHP_SELF'] . '?msg=deleted');
            exit;
        } else {
            $error = "خطا در حذف محصول.";
        }
    } else {
        $error = "پارامترهای نامعتبر.";
    }
}

// بارگذاری محصولات از فایل‌ها
$allProducts = [];

foreach ($productFiles as $file) {
    $filePath = $productDir . $file;
    if (!file_exists($filePath)) continue;

    $htmlContent = file_get_contents($filePath);
    if (!$htmlContent) continue;

    $dom = new DOMDocument();
    @$dom->loadHTML('<?xml encoding="utf-8" ?>' . $htmlContent);

    $xpath = new DOMXPath($dom);
    $productNodes = $xpath->query("//*[contains(concat(' ', normalize-space(@class), ' '), ' naviproduct ')]");

    foreach ($productNodes as $prodNode) {
        $id = $prodNode->getAttribute('data-id');
        if (!$id) continue;

        $nameNode = $xpath->query(".//*[contains(concat(' ', normalize-space(@class), ' '), ' product-name ')]", $prodNode);
        $name = $nameNode->length > 0 ? trim($nameNode->item(0)->textContent) : "بدون نام";

        $priceNode = $xpath->query(".//*[contains(concat(' ', normalize-space(@class), ' '), ' poduct-price ')]/h4", $prodNode);
        $price = $priceNode->length > 0 ? trim($priceNode->item(0)->textContent) : "-";

       $imgNode = $xpath->query(".//*[contains(concat(' ', normalize-space(@class), ' '), ' imgholder ')]//img", $prodNode);
$imgSrc = $imgNode->length > 0 ? $imgNode->item(0)->getAttribute('src') : "";

$linkNode = $xpath->query(".//*[contains(concat(' ', normalize-space(@class), ' '), ' imgholder ')]//a", $prodNode);
$linkHref = $linkNode->length > 0 ? $linkNode->item(0)->getAttribute('href') : "";

// === این دو خط را همین‌جا اضافه کن ===
if ($imgSrc && strpos($imgSrc, '/') !== 0) {
    $imgSrc = '../' . $imgSrc;
}
if ($linkHref && strpos($linkHref, '/') !== 0) {
    $linkHref = '../' . $linkHref;
}


        $allProducts[] = [
            'id' => $id,
            'name' => $name,
            'price' => $price,
            'img' => $imgSrc,
            'link' => $linkHref,
            'file' => $file,
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>مدیریت محصولات</title>
<style>
body {
    font-family: Tahoma, sans-serif;
    background: #f5f6fa;
    margin: 0; padding: 20px;
}
.container {
    max-width: 1200px;
    margin: auto;
    background: #fff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,.05);
}
table {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
}
th, td {
    border: 1px solid #ddd;
    padding: 10px;
    text-align: center;
}
th {
    background: #f1f3f5;
}
img.product-img {
    width: 70px;
    height: 70px;
    object-fit: contain;
}
button.delete-btn {
    padding: 6px 12px;
    background-color: #e74c3c;
    border: none;
    border-radius: 6px;
    color: white;
    cursor: pointer;
}
button.delete-btn:hover {
    background-color: #c0392b;
}
.message {
    margin-bottom: 15px;
    padding: 10px;
    border-radius: 6px;
    background-color: #d4edda;
    color: #155724;
}
.error {
    margin-bottom: 15px;
    padding: 10px;
    border-radius: 6px;
    background-color: #f8d7da;
    color: #721c24;
}
</style>
</head>
<body>
<div class="container">
    <h1>مدیریت محصولات</h1>
    <?php if (!empty($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
        <div class="message">محصول با موفقیت حذف شد.</div>
    <?php endif; ?>
    <?php if (!empty($error)): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>تصویر</th>
                <th>نام محصول</th>
                <th>قیمت</th>
                <th>فایل منبع</th>
                <th>لینک محصول</th>
                <th>حذف محصول</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($allProducts): ?>
                <?php foreach ($allProducts as $index => $p): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td>
                            <?php if ($p['img']): ?>
                                <img src="<?= htmlspecialchars($p['img']) ?>" alt="<?= htmlspecialchars($p['name']) ?>" class="product-img" />
                            <?php else: ?>-<?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($p['name']) ?></td>
                        <td><?= htmlspecialchars($p['price']) ?></td>
                        <td><?= htmlspecialchars($p['file']) ?></td>
                        <td>
                            <?php if ($p['link']): ?>
                                <a href="<?= htmlspecialchars($p['link']) ?>" target="_blank">نمایش</a>
                            <?php else: ?>-<?php endif; ?>
                        </td>
                        <td>
                            <form method="post" onsubmit="return confirm('آیا مطمئن هستید که می‌خواهید این محصول را حذف کنید؟');">
                                <input type="hidden" name="delete_product" value="1" />
                                <input type="hidden" name="product_id" value="<?= htmlspecialchars($p['id']) ?>" />
                                <input type="hidden" name="file" value="<?= htmlspecialchars($p['file']) ?>" />
                                <button type="submit" class="delete-btn">حذف محصول</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="7">محصولی یافت نشد.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>