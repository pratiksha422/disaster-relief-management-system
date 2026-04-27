<?php
header('Content-Type: application/json');
require 'db.php';

$stmt = $pdo->query("SELECT * FROM resources ORDER BY added_at DESC");
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
?>