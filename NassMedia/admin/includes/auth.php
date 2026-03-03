<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/constants.php';
require_once __DIR__ . '/../../includes/functions.php';

// session management
if (session_status() === PHP_SESSION_NONE) session_start();

function requireLogin() {
    if (empty($_SESSION['admin_id'])) {
        header('Location: ' . BASE_URL . '/admin/login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
        exit;
    }
}

function currentAdmin() {
    return $_SESSION['admin'] ?? null;
}

function hasRole($roles) {
    $admin = currentAdmin();
    if (!$admin) return false;
    if (is_string($roles)) $roles = [$roles];
    return in_array($admin['role'], $roles);
}

function logActivity($action, $details = '') {
    global $conn;
    $adminId = $_SESSION['admin_id'] ?? null;
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    $stmt = $conn->prepare("INSERT INTO activity_logs (admin_id,action,details,ip_address) VALUES (?,?,?,?)");
    $stmt->bind_param('isss', $adminId, $action, $details, $ip);
    $stmt->execute();
}

function getAdminCounts() {
    global $conn;
    $counts = [];
    $tables = [
        'requests'  => "SELECT COUNT(*) FROM service_requests WHERE status='pending'",
        'messages'  => "SELECT COUNT(*) FROM contact_messages WHERE status='unread'",
        'projects'  => "SELECT COUNT(*) FROM portfolio_projects",
        'posts'     => "SELECT COUNT(*) FROM blog_posts WHERE status='published'",
        'trainings' => "SELECT COUNT(*) FROM training_registrations WHERE status='pending'",
        'services'  => "SELECT COUNT(*) FROM services WHERE visible=1",
    ];
    foreach ($tables as $key => $sql) {
        $r = $conn->query($sql);
        $counts[$key] = $r ? $r->fetch_row()[0] : 0;
    }
    return $counts;
}
