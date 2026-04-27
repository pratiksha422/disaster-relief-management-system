<?php
header('Content-Type: application/json');
session_start();
require 'db.php';

$user_id       = $_SESSION['user_id'] ?? null;
$resource_name = trim($_POST['resource_name'] ?? '');
$quantity      = (int)($_POST['quantity'] ?? 0);
$reason        = trim($_POST['reason'] ?? '');

if (!$user_id)
    exit(json_encode(['success' => false, 'message' => 'Login required.']));

if (!$resource_name || !$quantity || !$reason)
    exit(json_encode(['success' => false, 'message' => 'All fields required.']));

$stmt = $pdo->prepare("INSERT INTO resource_requests (user_id, resource_name, quantity, reason) VALUES (?,?,?,?)");
$stmt->execute([$user_id, $resource_name, $quantity, $reason]);

echo json_encode(['success' => true, 'message' => 'Request submitted for approval.']);
?>