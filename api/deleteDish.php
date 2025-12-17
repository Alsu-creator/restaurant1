<?php
header('Content-Type: application/json');
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Метод не поддерживается']);
    exit();
}

$inputData = json_decode(file_get_contents('php://input'), true);
$dishId = isset($inputData['dishId']) ? intval($inputData['dishId']) : 0;

if ($dishId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Неверный ID блюда']);
    exit();
}

$checkSql = "SELECT COUNT(*) as orderCount FROM order_dishes WHERE dish_id = $dishId";
$checkResult = mysqli_query($connection, $checkSql);
$row = $checkResult ? mysqli_fetch_assoc($checkResult) : ['orderCount' => 0];

if ($row['orderCount'] > 0) {
    echo json_encode([
        'success' => false, 
        'message' => 'Нельзя удалить блюдо, которое есть в заказах'
    ]);
    exit();
}

$sql = "DELETE FROM dishes WHERE id = $dishId";

if (mysqli_query($connection, $sql)) {
    echo json_encode(['success' => true, 'message' => 'Блюдо успешно удалено']);
} else {
    echo json_encode(['success' => false, 'message' => 'Ошибка базы данных: ' . mysqli_error($connection)]);
}

mysqli_close($connection);
?>