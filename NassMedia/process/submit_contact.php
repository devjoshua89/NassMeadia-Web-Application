<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success'=>false,'message'=>'Invalid request']); exit;
}

$name    = sanitize($_POST['name'] ?? '');
$email   = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
$phone   = sanitize($_POST['phone'] ?? '');
$subject = sanitize($_POST['subject'] ?? '');
$message = sanitize($_POST['message'] ?? '');

if (!$name || !$email || !$message) {
    echo json_encode(['success'=>false,'message'=>'Name, email and message are required.']); exit;
}

$stmt = $conn->prepare("INSERT INTO contact_messages (name,email,phone,subject,message) VALUES (?,?,?,?,?)");
$stmt->bind_param('sssss', $name, $email, $phone, $subject, $message);
if ($stmt->execute()) {
    echo json_encode(['success'=>true,'message'=>'Message sent! We\'ll respond within 24 hours.']);
} else {
    echo json_encode(['success'=>false,'message'=>'Message failed to send. Please try again.']);
}
