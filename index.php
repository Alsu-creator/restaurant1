<?php
require_once 'config.php';

function getClientCount($conn) {
    $sql = "SELECT COUNT(*) as count FROM clients";
    $result = mysqli_query($conn, $sql);
    
    if (!$result) {
        error_log("Ошибка запроса getClientCount: " . mysqli_error($conn));
        return 0;
    }
    
    $row = mysqli_fetch_assoc($result);
    return $row ? $row['count'] : 0;
}

function getDishCount($conn) {
    $sql = "SELECT COUNT(*) as count FROM dishes";
    $result = mysqli_query($conn, $sql);
    
    if (!$result) {
        error_log("Ошибка запроса getDishCount: " . mysqli_error($conn));
        return 0;
    }
    
    $row = mysqli_fetch_assoc($result);
    return $row ? $row['count'] : 0;
}

function getOrderCount($conn) {
    $sql = "SELECT COUNT(*) as count FROM orders";
    $result = mysqli_query($conn, $sql);
    
    if (!$result) {
        error_log("Ошибка запроса getOrderCount: " . mysqli_error($conn));
        return 0;
    }
    
    $row = mysqli_fetch_assoc($result);
    return $row ? $row['count'] : 0;
}

function getRecentOrders($conn) {
    $sql = "SELECT o.id, c.name as clientName, o.created_at as createdAt 
            FROM orders o
            JOIN clients c ON o.client_id = c.id
            ORDER BY o.created_at DESC 
            LIMIT 5";
    
    $result = mysqli_query($conn, $sql);
    
    if (!$result) {
        error_log("Ошибка запроса getRecentOrders: " . mysqli_error($conn));
        return [];
    }
    
    $orders = [];
    while($row = mysqli_fetch_assoc($result)) {
        $orders[] = $row;
    }
    return $orders;
}

$clientCount = getClientCount($connection);
$dishCount = getDishCount($connection);
$orderCount = getOrderCount($connection);
$recentOrders = getRecentOrders($connection);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Панель управления</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Ресторан</h1>
          
        </header>
        
        <nav class="nav">
            <a href="index.php" class="active"> Главная</a>
            <a href="clients.php"> Клиенты</a>
            <a href="dishes.php"> Меню</a>
            <a href="orders.php">Заказы</a>
            <a href="createOrder.php" class="btn"> Новый заказ</a>
        </nav>
        
        <div class="dashboard">
            <div class="card">
                <h2>Быстрые действия</h2>
                <a href="createOrder.php" class="btn"> Создать заказ</a>
                <a href="clients.php" class="btn"> Добавить клиента</a>
                <a href="dishes.php" class="btn"> Добавить блюдо</a>
                <a href="orders.php" class="btn"> Посмотреть заказы</a>
            </div>
            
            <div class="card">
                <h2>Статистика</h2>
                <div class="stats">
                    <div class="stat">
                        <div class="statNumber"><?php echo $clientCount; ?></div>
                        <div class="statLabel">Клиентов</div>
                    </div>
                    <div class="stat">
                        <div class="statNumber"><?php echo $dishCount; ?></div>
                        <div class="statLabel">Блюд в меню</div>
                    </div>
                    <div class="stat">
                        <div class="statNumber"><?php echo $orderCount; ?></div>
                        <div class="statLabel">Заказов</div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card">
            <h2>Последние заказы</h2>
            <?php if (!empty($recentOrders)): ?>
                <table>
                    <tr>
                        <th>№ Заказа</th>
                        <th>Клиент</th>
                        <th>Дата</th>
                    </tr>
                    <?php foreach($recentOrders as $order): ?>
                    <tr>
                        <td class="orderId">#<?php echo $order['id']; ?></td>
                        <td><?php echo htmlspecialchars($order['clientName']); ?></td>
                        <td class="orderDate"><?php echo $order['createdAt']; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            <?php else: ?>
                <p>Пока нет заказов.</p>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
  
    function deleteItem(url, itemType) {
        if (confirm(`Удалить этот ${itemType}?`)) {
            fetch(url, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                }
            })
            .then(response => {
                if (response.ok) {
                    alert(`${itemType} успешно удален!`);
                    location.reload();
                } else {
                    alert('Ошибка при удалении');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Ошибка при удалении');
            });
        }
    }
    </script>
</body>
</html>
<?php mysqli_close($connection); ?>