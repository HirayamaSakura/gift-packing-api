<?php
header('Content-Type: application/json; charset=utf-8');

try {
    require_once 'db_connect.php';

    $pdo = getDbConnection();

    $stmt = $pdo->prepare("SELECT
        users.name AS user_name,
        gift_types.name AS gift_name,
        packing_records.packed_at
    FROM packing_records
    INNER JOIN users
    ON packing_records.user_id = users.id
    INNER JOIN gift_types
    ON packing_records.gift_type_id = gift_types.id
    ORDER BY packing_records.packed_at DESC");

    $stmt->execute();

    $history = $stmt->fetchAll();

    echo json_encode($history, JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'error' => 'データベースエラーが発生しました'
    ], JSON_UNESCAPED_UNICODE);
}
