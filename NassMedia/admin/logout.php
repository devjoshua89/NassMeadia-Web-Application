<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/constants.php';

if (!empty($_SESSION['admin_id'])) {
    $adminId = $_SESSION['admin_id'];
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    $conn->query("INSERT INTO activity_logs (admin_id,action,details,ip_address) VALUES ($adminId,'logout','Admin logged out','$ip')");
}

session_destroy();
header('Location: ' . BASE_URL . '/admin/login.php');
exit;
