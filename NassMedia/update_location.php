<?php
require_once __DIR__ . '/config/db.php';
$address = 'Jos, Plateau State, Nigeria';
$key = 'site_address';
$stmt = $conn->prepare("UPDATE settings SET `value` = ? WHERE `key` = ?");
$stmt->bind_param('ss', $address, $key);
if ($stmt->execute()) {
    echo "Successfully updated site_address to: $address\n";
} else {
    echo "Error updating site_address: " . $conn->error . "\n";
}
?>