<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success'=>false,'message'=>'Invalid request']); exit;
}

$name         = sanitize($_POST['name'] ?? '');
$email        = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
$phone        = sanitize($_POST['phone'] ?? '');
$serviceType  = sanitize($_POST['service_type'] ?? '');
$eventDate    = sanitize($_POST['event_date'] ?? '') ?: null;
$location     = sanitize($_POST['location'] ?? '');
$budgetRange  = sanitize($_POST['budget_range'] ?? '');
$message      = sanitize($_POST['message'] ?? '');

// Validation
if (!$name || !$email || !$serviceType) {
    echo json_encode(['success'=>false,'message'=>'Name, email and service are required.']); exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success'=>false,'message'=>'Invalid email address.']); exit;
}

// File upload
$filePath = null;
if (!empty($_FILES['attachment']['name'])) {
    $upload = handleFileUpload($_FILES['attachment'], 'requests', array_merge(ALLOWED_IMAGE_TYPES, ALLOWED_VIDEO_TYPES, ['application/pdf']));
    if ($upload['success']) {
        $filePath = $upload['path'];
    }
}

$stmt = $conn->prepare("INSERT INTO service_requests (name,email,phone,service_type,event_date,location,budget_range,message,file_path) VALUES (?,?,?,?,?,?,?,?,?)");
$stmt->bind_param('sssssssss', $name, $email, $phone, $serviceType, $eventDate, $location, $budgetRange, $message, $filePath);

if ($stmt->execute()) {
    echo json_encode(['success'=>true,'message'=>'Request submitted! We\'ll be in touch within 24 hours.']);
} else {
    echo json_encode(['success'=>false,'message'=>'Submission failed. Please try again.']);
}
