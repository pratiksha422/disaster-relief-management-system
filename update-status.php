<?php
header('Content-Type: application/json');
session_start();
require 'db.php';

if (($_SESSION['role'] ?? '') !== 'admin')
    exit(json_encode(['success' => false, 'message' => 'Unauthorized.']));

$id     = (int)($_POST['id'] ?? 0);
$status = $_POST['status'] ?? '';

if (!in_array($status, ['Pending', 'Resolved']))
    exit(json_encode(['success' => false, 'message' => 'Invalid status.']));

$stmt = $pdo->prepare("UPDATE disaster_reports SET status = ? WHERE id = ?");
$stmt->execute([$status, $id]);

echo json_encode(['success' => true]);
?>