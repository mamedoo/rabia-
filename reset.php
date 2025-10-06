<?php
require "config.php";

$newPassword = "Mahdi80@&!";  // هرچی خواستی بزن
$newHash = password_hash($newPassword, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (username, email, password, role)
                        VALUES ('admin', 'admin@example.com', ?, 'admin')
                        ON DUPLICATE KEY UPDATE password=VALUES(password)");
$stmt->bind_param("s", $newHash);

if ($stmt->execute()) {
    echo "✅ پسورد admin ریست شد به: $newPassword";
} else {
    echo "❌ خطا: " . $stmt->error;
}
