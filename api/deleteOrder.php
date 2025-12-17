<?php
header('Content-Type: application/json');
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Метод не поддерживается']);
    exit();
}

$inputData = json_decode(file_get_contents('php://input'), true);
$orderId = isset($inputData['orderId']) ? intval($inputData['orderId']) : 0;

if ($orderId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Неверный ID заказа']);
    exit();
}

mysqli_begin_transaction($connection);

try {
    $sql1 = "DELETE FROM order_dishes WHERE order_id = $orderId";
    if (!mysqli_query($connection, $sql1)) {
        throw new Exception('Ошибка при удалении блюд заказа');
    }
    $sql2 = "DELETE FROM orders WHERE id = $orderId";
    if (!mysqli_query($connection, $sql2)) {
        throw new Exception('Ошибка при удалении заказа');
    }
    mysqli_commit($connection);
    echo json_encode(['success' => true, 'message' => 'Заказ успешно удален']);
    
} catch (Exception $e) {
    mysqli_rollback($connection);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

mysqli_close($connection);
?>