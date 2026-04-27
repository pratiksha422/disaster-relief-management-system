<?php
header('Content-Type: application/json');
require 'db.php';

$stmt = $pdo->query("SELECT * FROM disaster_reports ORDER BY reported_at DESC");
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
?>