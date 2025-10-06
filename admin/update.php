<?php
require "../config.php";

if (!isset($_SESSION['admin_id'])) {
header("Location: ../login.php");    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = intval($_POST['order_id']);
    $status = $conn->real_escape_string($_POST['status']);
    $post_tracking = $conn->real_escape_string($_POST['post_tracking'] ?? '');

    $stmt = $conn->prepare("UPDATE orders SET status=?, post_tracking=? WHERE id=?");
    $stmt->bind_param("ssi", $status, $post_tracking, $order_id);
    $stmt->execute();
    $stmt->close();

    header("Location: dashboard.php");
    exit;
}
?>
