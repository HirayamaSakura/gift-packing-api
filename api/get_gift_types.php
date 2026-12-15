<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'db_connect.php';
$pdo = getDbConnection();
$stmt = $pdo->prepare("SELECT * FROM gift_types ORDER BY id ASC");
$stmt->execute();
$giftTypes = $stmt->fetchAll();
echo json_encode($giftTypes, JSON_UNESCAPED_UNICODE);