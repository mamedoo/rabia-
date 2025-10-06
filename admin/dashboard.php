<?php
require_once __DIR__ . '/../auth.php';
requireLogin();
if (!isAdmin()) {
    echo "دسترسی غیرمجاز!";
    exit;
}

require_once __DIR__ . '/../config.php';

// وضعیت‌های مجاز برای تغییر توسط ادمین
$VALID_STATUSES = ['paid', 'shipped','waiting_payment'];
$STATUS_LABELS = [
    'waiting_payment' => 'در انتظار پرداخت',
    'paid'            => 'پرداخت شده',
    'shipped'         => 'تحویل به پست',
];

// تغییر وضعیت سفارش توسط ادمین
if (($_POST['action'] ?? '') === 'update_status') {
    $orderId = (int)($_POST['order_id'] ?? 0);
    $newStatus = $_POST['status'] ?? '';
    if ($orderId > 0 && in_array($newStatus, $VALID_STATUSES, true)) {
        $stmt = $conn->prepare("UPDATE orders SET status=? WHERE id=?");
        $stmt->bind_param("si", $newStatus, $orderId);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: dashboard.php");
    exit;
}

// ویرایش کد پیگیری پست فقط وقتی وضعیت shipped باشد
if (($_POST['action'] ?? '') === 'update_post_tracking') {
    $orderId = (int)($_POST['order_id'] ?? 0);
    $postTracking = trim($_POST['post_tracking'] ?? '');
    if ($orderId > 0) {
        $check = $conn->prepare("SELECT status FROM orders WHERE id=?");
        $check->bind_param("i", $orderId);
        $check->execute();
        $result = $check->get_result()->fetch_assoc();
        $check->close();

        if ($result && $result['status'] === 'shipped') {
            $stmt = $conn->prepare("UPDATE orders SET post_tracking=? WHERE id=?");
            $stmt->bind_param("si", $postTracking, $orderId);
            $stmt->execute();
            $stmt->close();
        }
    }
    header("Location: dashboard.php");
    exit;
}

// حذف سفارش
if (($_POST['action'] ?? '') === 'delete_order') {
    $orderId = (int)($_POST['order_id'] ?? 0);
    if ($orderId > 0) {
        $stmt = $conn->prepare("DELETE FROM orders WHERE id=?");
        $stmt->bind_param("i", $orderId);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: dashboard.php");
    exit;
}

// واکشی سفارش‌ها
$q = "SELECT o.id, o.user_id, o.status, o.total_price, o.created_at,
       o.tracking_code, o.post_tracking,
       o.shipping_name, o.shipping_phone, o.shipping_address,
       COALESCE(u.username, u.email, CONCAT('کاربر #', o.user_id)) AS customer
FROM orders o
LEFT JOIN users u ON u.id = o.user_id
ORDER BY o.id DESC
LIMIT 300
";
$res = $conn->query($q);
$orders = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
// گرفتن تمام order_id های موجود
$orderIds = array_column($orders, 'id');
$orderItemsMap = [];

if ($orderIds) {
    $placeholders = implode(',', array_fill(0, count($orderIds), '?'));
    $types = str_repeat('i', count($orderIds));

$stmt = $conn->prepare("SELECT order_id, title, color, size FROM order_items WHERE order_id IN ($placeholders)");    $stmt->bind_param($types, ...$orderIds);
    $stmt->execute();
    $res = $stmt->get_result();

    while ($row = $res->fetch_assoc()) {
    $display = $row['title'];
    if (!empty($row['color'])) {
        $display .= ' | رنگ: ' . $row['color'];
    }
    if (!empty($row['size'])) {
        $display .= ' | سایز: ' . $row['size'];
    }
    $orderItemsMap[$row['order_id']][] = $display;
}
}

?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="stylesheet" href="../styles/app.css">
<title>مدیریت سفارش‌ها</title>
<style>
body {
    font-family: 'Tahoma', sans-serif;
    background:#f5f6fa;
    margin:0;
}
.container {
    max-width:1500px;
    margin:24px auto;
    background:#fff;
    padding:16px;
    border-radius:12px;
    box-shadow:0 4px 12px rgba(0,0,0,.05);
}
h1 {
    margin:0 0 16px 0;
    font-size:1.4rem;
}
table {
    width:100%;
    border-collapse:collapse;
    font-size:14px;
}
th, td {
    padding:10px;
    border-bottom:1px solid #eee;
    text-align:center;
    vertical-align: middle;
}
th {
    background:#f1f3f5;
    font-weight:bold;
}
tr:hover {
    background:#fafafa;
}
select, input, button {
    padding:6px 10px;
    border-radius:6px;
    border:1px solid #ccc;
    font-size:13px;
}
button {
    cursor:pointer;
    background:#3a6047;
    color:#fff;
    border:none;
    transition:0.3s;
}
button:hover {
    background:#2d4c37;
}
button[disabled] {
    background:#ccc;
    cursor:not-allowed;
}
button.delete-btn {
    background:#e74c3c;
}
button.delete-btn:hover {
    background:#c0392b;
}
.badge {
    padding:4px 10px;
    border-radius:20px;
    font-size:12px;
    font-weight:bold;
}
.badge.waiting_payment { background:#fff3cd; color:#856404; }
.badge.paid { background:#d4edda; color:#155724; }
.badge.shipped { background:#cfe2ff; color:#0c5460; }
.topbar {
    display:flex;
    align-items:center;
    justify-content:space-between;
    margin-bottom:12px;
    flex-wrap:wrap;
}
a.btn {
    display:inline-block;
    padding:8px 14px;
    background:#3a6047;
    color:#fff;
    border-radius:6px;
    text-decoration:none;
    font-size:14px;
}
a.btn:hover {
    background:#2d4c37;
}
.table-container {
    width:100%;
    overflow-x:auto;
}
ul {
    padding:0;
    margin:0;
    list-style:none;
    text-align:right;
}
@media(max-width:768px) {
    table, thead, tbody, th, td, tr {
        font-size:12px;
    }
    th, td {
        padding:6px;
    }
    .container {
        padding:8px;
    }
}
</style>
</head>
<body>
<div class="container">
  <a href="order-management.php">مدیریت محصولات</a>
  <div class="topbar">
    <h1>مدیریت سفارش‌ها</h1>
    <a class="btn" href="../index.php">بازگشت به سایت</a>
  </div>

  <div class="table-container">
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>کاربر</th>
          <th>گیرنده</th>
          <th>موبایل</th>
          <th>آدرس</th>
          <th>نام محصول</th>
          <th>مبلغ</th>
          <th>تاریخ</th>
          <th>کد خرید</th>
          <th>کد پست</th>
          <th>وضعیت</th>
          <th>تغییر وضعیت</th>
          <th>حذف</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($orders as $o): ?>
          <tr>
            <td><?= (int)$o['id'] ?></td>
            <td><?= htmlspecialchars($o['customer']) ?></td>
            <td><?= htmlspecialchars($o['shipping_name'] ?? '-') ?></td>
            <td><?= htmlspecialchars($o['shipping_phone'] ?? '-') ?></td>
            <td><?= nl2br(htmlspecialchars($o['shipping_address'] ?? '-')) ?></td>
            <td>
              <?php if (!empty($orderItemsMap[$o['id']])): ?>
                  <ul>
                      <?php foreach ($orderItemsMap[$o['id']] as $title): ?>
                          <li><?= htmlspecialchars($title) ?></li>
                      <?php endforeach; ?>
                  </ul>
              <?php else: ?>
                  -
              <?php endif; ?>
            </td>
            <td><?= number_format((int)$o['total_price']) ?></td>
            <td><?= htmlspecialchars($o['created_at']) ?></td>
            <td><?= htmlspecialchars($o['tracking_code'] ?? '-') ?></td>
            <td>
              <form method="post" style="display:flex; gap:6px; justify-content:center;">
                <input type="hidden" name="action" value="update_post_tracking">
                <input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>">
                <input type="text" name="post_tracking" value="<?= htmlspecialchars($o['post_tracking'] ?? '') ?>" placeholder="وارد کنید"
                  <?= $o['status'] !== 'shipped' ? 'disabled' : '' ?> style="flex:1; min-width:100px;">
                <button type="submit" <?= $o['status'] !== 'shipped' ? 'disabled' : '' ?>>ذخیره</button>
              </form>
            </td>
            <td>
              <span class="badge <?= htmlspecialchars($o['status']) ?>">
                <?= $STATUS_LABELS[$o['status']] ?? 'در انتظار پرداخت' ?>
              </span>
            </td>
            <td>
              <form method="post" style="display:flex; gap:8px; justify-content:center;">
                <input type="hidden" name="action" value="update_status">
                <input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>">
                <select name="status">
                  <option value="waiting_payment" <?= $o['status'] === 'waiting_payment' ? 'selected' : '' ?>><?= $STATUS_LABELS['waiting_payment'] ?></option>
                  <option value="paid" <?= $o['status'] === 'paid' ? 'selected' : '' ?>><?= $STATUS_LABELS['paid'] ?></option>
                  <option value="shipped" <?= $o['status'] === 'shipped' ? 'selected' : '' ?>><?= $STATUS_LABELS['shipped'] ?></option>
                </select>
                <button type="submit">ذخیره</button>
              </form>
            </td>
            <td>
              <form method="post" style="display:inline">
                <input type="hidden" name="action" value="delete_order">
                <input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>">
                <button type="submit" class="delete-btn" onclick="return confirm('آیا از حذف این سفارش مطمئن هستید؟')">حذف</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$orders): ?>
          <tr><td colspan="13">سفارشی یافت نشد.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>

