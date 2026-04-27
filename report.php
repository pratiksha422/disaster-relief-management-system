<?php
header('Content-Type: application/json');
session_start();
require 'db.php';

$name          = trim($_POST['name'] ?? '');
$location      = trim($_POST['location'] ?? '');
$disaster_type = trim($_POST['disaster_type'] ?? '');
$description   = trim($_POST['description'] ?? '');
$user_id       = $_SESSION['user_id'] ?? null;

if (!$name || !$location || !$disaster_type || !$description)
    exit(json_encode(['success' => false, 'message' => 'All fields required.']));

$stmt = $pdo->prepare("INSERT INTO disaster_reports (user_id, name, location, disaster_type, description) VALUES (?,?,?,?,?)");
$stmt->execute([$user_id, $name, $location, $disaster_type, $description]);

echo json_encode(['success' => true]);
?>