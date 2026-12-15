<?php
header('Content-Type: application/json; charset=utf-8');


if (!isset($_POST['user_id']) || !isset($_POST['gift_type_id'])) {
http_response_code(400);
echo json_encode([
        'error' => '必要なデータがありません'
    ]);
    exit;
}
else{
    $userId = $_POST['user_id'];
    $giftTypeId =$_POST['gift_type_id'];
if (is_array($userId) || is_array($giftTypeId)) {
        http_response_code(400);
        echo json_encode([
            'error' => '入力値が正しくありません'
        ]);
        exit;
        }
    if(filter_var($userId, FILTER_VALIDATE_INT) === false
        ||filter_var($giftTypeId, FILTER_VALIDATE_INT) === false
        ||$userId <= 0
        ||$giftTypeId <= 0){
        http_response_code(400);
        echo json_encode([
            'error' => '入力値が正しくありません'
        ]);
        exit;
    }
    else{
        try{
            require_once __DIR__ . '/db_connect.php';
            $pdo = getDbConnection();
            $pdo->beginTransaction();
            $sql = "SELECT id FROM users WHERE id = ?";
            $stmt = $pdo->prepare($sql);

            $stmt->execute([$userId]);

            $user = $stmt->fetch();
            if ($user === false) {
                    $pdo->rollBack();
                    http_response_code(404);
                    echo json_encode([
                        'error' => 'ユーザーが存在しません'
                    ]);
                    exit;
                }
            $sql = "SELECT id FROM gift_types WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$giftTypeId]);
            $giftType = $stmt->fetch();
            if ($giftType === false) {
                 $pdo->rollBack();
                 http_response_code(404);
                 echo json_encode([
                    'error' => 'プレゼントの種類が存在しません'
                    ]);
                    exit;
                }
            $sql = "
            INSERT INTO packing_records
            (user_id, gift_type_id)
            VALUES (:user_id, :gift_type_id)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':user_id' => $userId,
                ':gift_type_id' => $giftTypeId
            ]);
            $sql = "UPDATE users
            SET total_packed = total_packed + 1
            WHERE id = :user_id
            ";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':user_id' => $userId
               ]);

            if ($stmt->rowCount() === 0) {
                throw new Exception('ユーザーが見つかりません');
            }
            $pdo->commit();

            echo json_encode([
                'success' => true,
                'message' => '梱包が完了しました'
            ]);
        }
       catch (Throwable $e) {
            error_log($e->getMessage());

            if (isset($pdo) && $pdo->inTransaction()) {
               try{
                  $pdo->rollBack();
               }

                catch (Throwable $rollbackError){
                   error_log($rollbackError->getMessage());
                }
            }
            http_response_code(500);
            echo json_encode([
            'error' => '梱包処理に失敗しました'
            ]);
        }
    }
}