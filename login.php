<?php
header('Content-Type: application/json');
session_start();
require 'db.php';

$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$is_admin = $_POST['is_admin'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user || !password_verify($password, $user['password']))
    exit(json_encode(['success' => false, 'message' => 'Invalid email or password.']));

if ($is_admin && $user['role'] !== 'admin')
    exit(json_encode(['success' => false, 'message' => 'Access denied.']));

$_SESSION['user_id'] = $user['id'];
$_SESSION['role']    = $user['role'];
$_SESSION['name']    = $user['name'];

echo json_encode(['success' => true]);
?>