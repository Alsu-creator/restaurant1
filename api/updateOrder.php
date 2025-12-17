<?php
header('Content-Type: application/json');
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Метод не поддерживается']);
    exit();
}

$inputData = json_decode(file_get_contents('php://input'), true);
$orderId = isset($inputData['orderId']) ? intval($inputData['orderId']) : 0;
$dishIds = isset($inputData['dishIds']) ? $inputData['dishIds'] : [];

if ($orderId <= 0 || empty($dishIds)) {
    echo json_encode(['success' => false, 'message' => 'Неверные данные']);
    exit();
}

$checkSql = "SELECT id FROM orders WHERE id = $orderId";
$checkResult = mysqli_query($connection, $checkSql);
if (!$checkResult || mysqli_num_rows($checkResult) === 0) {
    echo json_encode(['success' => false, 'message' => 'Заказ не найден']);
    exit();
}

mysqli_begin_transaction($connection);

try {

    $deleteSql = "DELETE FROM order_dishes WHERE order_id = $orderId";
    if (!mysqli_query($connection, $deleteSql)) {
        throw new Exception('Ошибка при очистке заказа');
    }
    
    foreach ($dishIds as $dishId) {
        $dishId = intval($dishId);
        if ($dishId > 0) {
            $insertSql = "INSERT INTO order_dishes (order_id, dish_id) VALUES ($orderId, $dishId)";
            if (!mysqli_query($connection, $insertSql)) {
                throw new Exception('Ошибка при добавлении блюда');
            }
        }
    }
    
   
    mysqli_commit($connection);
    echo json_encode(['success' => true, 'message' => 'Заказ успешно обновлен']);
    
} catch (Exception $e) {
    mysqli_rollback($connection);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

mysqli_close($connection);
?>