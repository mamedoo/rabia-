<?php

// config.php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$DB_HOST = "localhost";
$DB_USER = "root";
$DB_PASS = "";
$DB_NAME = "shop";

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
$conn->set_charset("utf8mb4");

if (session_status() !== PHP_SESSION_ACTIVE) session_start();

function e($s){ return htmlspecialchars($s ?? "", ENT_QUOTES, "UTF-8"); }
