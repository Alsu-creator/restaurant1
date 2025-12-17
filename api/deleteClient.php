<?php
header('Content-Type: application/json');
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Метод не поддерживается']);
    exit();
}

$inputData = json_decode(file_get_contents('php://input'), true);
$clientId = isset($inputData['clientId']) ? intval($inputData['clientId']) : 0;

if ($clientId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Неверный ID клиента']);
    exit();
}

$checkSql = "SELECT COUNT(*) as orderCount FROM orders WHERE client_id = $clientId";
$checkResult = mysqli_query($connection, $checkSql);
$row = $checkResult ? mysqli_fetch_assoc($checkResult) : ['orderCount' => 0];

if ($row['orderCount'] > 0) {
    echo json_encode([
        'success' => false, 
        'message' => 'Нельзя удалить клиента, у которого есть заказы'
    ]);
    exit();
}

$sql = "DELETE FROM clients WHERE id = $clientId";

if (mysqli_query($connection, $sql)) {
    echo json_encode(['success' => true, 'message' => 'Клиент успешно удален']);
} else {
    echo json_encode(['success' => false, 'message' => 'Ошибка базы данных: ' . mysqli_error($connection)]);
}

mysqli_close($connection);
?>