<?php
header('Content-Type: application/json; charset=utf-8');

try {
    require_once 'db_connect.php';

    $pdo = getDbConnection();

    $stmt = $pdo->prepare("SELECT * FROM gift_types ORDER BY id ASC");
    $stmt->execute();

    $giftTypes = $stmt->fetchAll();

    echo json_encode($giftTypes, JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'error' => 'データベースエラーが発生しました'
    ], JSON_UNESCAPED_UNICODE);
}
