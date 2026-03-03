<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success'=>false,'message'=>'Invalid request']); exit;
}

$trainingId = intval($_POST['training_id'] ?? 0);
$name       = sanitize($_POST['name'] ?? '');
$email      = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
$phone      = sanitize($_POST['phone'] ?? '');
$message    = sanitize($_POST['message'] ?? '');

if (!$trainingId || !$name || !$email || !$phone) {
    echo json_encode(['success'=>false,'message'=>'All required fields must be filled.']); exit;
}

$stmt = $conn->prepare("INSERT INTO training_registrations (training_id,name,email,phone,message) VALUES (?,?,?,?,?)");
$stmt->bind_param('issss', $trainingId, $name, $email, $phone, $message);
if ($stmt->execute()) {
    echo json_encode(['success'=>true,'message'=>'Registration submitted! We will confirm your spot shortly.']);
} else {
    echo json_encode(['success'=>false,'message'=>'Registration failed. Please try again.']);
}
