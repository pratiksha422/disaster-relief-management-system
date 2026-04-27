<?php
header('Content-Type: application/json');
session_start();
require 'db.php';

if (($_SESSION['role'] ?? '') !== 'admin')
    exit(json_encode(['success' => false, 'message' => 'Unauthorized.']));

$donations = $pdo->query("SELECT *, 'donation' as type FROM donations WHERE status='Pending'")->fetchAll(PDO::FETCH_ASSOC);
$requests  = $pdo->query("SELECT *, 'request' as type FROM resource_requests WHERE status='Pending'")->fetchAll(PDO::FETCH_ASSOC);

echo json_encode(['donations' => $donations, 'requests' => $requests]);
?>