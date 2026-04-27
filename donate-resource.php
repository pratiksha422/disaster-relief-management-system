<?php
header('Content-Type: application/json');
session_start();
require 'db.php';

$user_id       = $_SESSION['user_id'] ?? null;
$resource_name = trim($_POST['resource_name'] ?? '');
$quantity      = (int)($_POST['quantity'] ?? 0);
$location      = trim($_POST['location'] ?? '');
$contact       = trim($_POST['contact'] ?? '');

if (!$user_id)
    exit(json_encode(['success' => false, 'message' => 'Login required.']));

if (!$resource_name || !$quantity || !$location || !$contact)
    exit(json_encode(['success' => false, 'message' => 'All fields required.']));

$stmt = $pdo->prepare("INSERT INTO donations (user_id, resource_name, quantity, location, contact) VALUES (?,?,?,?,?)");
$stmt->execute([$user_id, $resource_name, $quantity, $location, $contact]);

echo json_encode(['success' => true, 'message' => 'Donation submitted for approval.']);
?>