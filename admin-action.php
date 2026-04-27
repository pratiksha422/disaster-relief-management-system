<?php
header('Content-Type: application/json');
session_start();
require 'db.php';

if (($_SESSION['role'] ?? '') !== 'admin')
    exit(json_encode(['success' => false, 'message' => 'Unauthorized.']));

$type   = $_POST['type'] ?? '';   // 'donation' or 'request'
$id     = (int)($_POST['id'] ?? 0);
$action = $_POST['action'] ?? ''; // 'Approved' or 'Rejected'

if (!in_array($action, ['Approved', 'Rejected']))
    exit(json_encode(['success' => false, 'message' => 'Invalid action.']));

// Pick correct table
$table = $type === 'donation' ? 'donations' : 'resource_requests';

$stmt = $pdo->prepare("UPDATE $table SET status = ? WHERE id = ?");
$stmt->execute([$action, $id]);

// If donation approved → move to resources table
if ($type === 'donation' && $action === 'Approved') {
    $d = $pdo->prepare("SELECT * FROM donations WHERE id = ?");
    $d->execute([$id]);
    $row = $d->fetch(PDO::FETCH_ASSOC);
    $ins = $pdo->prepare("INSERT INTO resources (resource_name, quantity, location, contact) VALUES (?,?,?,?)");
    $ins->execute([$row['resource_name'], $row['quantity'], $row['location'], $row['contact']]);
}

echo json_encode(['success' => true]);
?>