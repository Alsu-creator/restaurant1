<?php
require_once 'config.php';

$sql = "SELECT o.id, c.name as clientName, c.phone, o.created_at as createdAt,
               GROUP_CONCAT(CONCAT(d.name, ' (', od.quantity, ' шт.)') SEPARATOR ', ') as dishList
        FROM orders o
        JOIN clients c ON o.client_id = c.id
        JOIN order_dishes od ON o.id = od.order_id
        JOIN dishes d ON od.dish_id = d.id
        GROUP BY o.id
        ORDER BY o.created_at DESC";
        
$result = mysqli_query($connection, $sql);
$orders = [];
if ($result) {
    while($row = mysqli_fetch_assoc($result)) {
        $orders[] = $row;
    }
} else {
    error_log("Ошибка запроса в orders.php: " . mysqli_error($connection));
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Заказы </title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Управление заказами</h1>
        </header>
        
        <nav class="nav">
            <a href="index.php">Главная</a>
            <a href="clients.php">Клиенты</a>
            <a href="dishes.php">Меню</a>
            <a href="orders.php" class="active">Заказы</a>
            <a href="createOrder.php" class="btn">Новый заказ</a>
        </nav>
        
        <div class="card">
            <h2>Все заказы</h2>
            <?php if (!empty($orders)): ?>
                <table>
                    <tr>
                        <th>№ Заказа</th>
                        <th>Клиент</th>
                        <th>Телефон</th>
                        <th>Дата</th>
                        <th>Блюда</th>
                        <th>Действия</th>
                    </tr>
                    <?php foreach($orders as $order): ?>
                    <tr>
                        <td class="orderId">#<?php echo $order['id']; ?></td>
                        <td><?php echo htmlspecialchars($order['clientName']); ?></td>
                        <td><?php echo htmlspecialchars($order['phone'] ?? 'Не указан'); ?></td>
                        <td class="orderDate"><?php echo $order['createdAt']; ?></td>
                        <td><?php echo htmlspecialchars($order['dishList']); ?></td>
                        <td>
                            <a href="orderDetails.php?id=<?php echo $order['id']; ?>" class="btn">Подробнее</a>
                            <button onclick="deleteOrder(<?php echo $order['id']; ?>)" 
                                    class="btn btn-danger">Удалить</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            <?php else: ?>
                <p>Пока нет заказов. </p>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
    function deleteOrder(orderId) {
        if (confirm('Удалить этот заказ?')) {
            fetch('api/deleteOrder.php', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ orderId: orderId })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Заказ успешно удален!');
                    location.reload();
                } else {
                    alert('Ошибка: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Ошибка при удалении заказа');
            });
        }
    }
    </script>
</body>
</html>
<?php mysqli_close($connection); ?>