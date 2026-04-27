<?php
header('Content-Type: application/json');
session_start();
require 'db.php';

$name     = trim($_POST['name'] ?? '');
$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (!$name || !$email || !$password)
    exit(json_encode(['success' => false, 'message' => 'All fields required.']));

if (strlen($password) < 6)
    exit(json_encode(['success' => false, 'message' => 'Password too short.']));

$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);
if ($stmt->fetch())
    exit(json_encode(['success' => false, 'message' => 'Email already registered.']));

$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
$stmt->execute([$name, $email, $hash]);

echo json_encode(['success' => true]);
?>