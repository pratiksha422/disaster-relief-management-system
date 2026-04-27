<?php
header('Content-Type: application/json');
session_start();
require 'db.php';

if (($_SESSION['role'] ?? '') !== 'admin')
    exit(json_encode(['success' => false, 'message' => 'Unauthorized.']));

$resource_name = trim($_POST['resource_name'] ?? '');
$quantity      = (int)($_POST['quantity'] ?? 0);
$location      = trim($_POST['location'] ?? '');
$contact       = trim($_POST['contact'] ?? '');

if (!$resource_name || !$quantity || !$location || !$contact)
    exit(json_encode(['success' => false, 'message' => 'All fields required.']));

$stmt = $pdo->prepare("INSERT INTO resources (resource_name, quantity, location, contact) VALUES (?,?,?,?)");
$stmt->execute([$resource_name, $quantity, $location, $contact]);

echo json_encode(['success' => true]);
?>