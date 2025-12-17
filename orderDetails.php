<?php
require_once 'config.php';

if (!isset($_GET['id'])) {
    header("Location: orders.php");
    exit();
}

$orderId = intval($_GET['id']);
$editMode = isset($_GET['edit']) && $_GET['edit'] == 'true';

$sql = "SELECT o.id, c.name as clientName, c.phone, o.created_at as createdAt
        FROM orders o
        JOIN clients c ON o.client_id = c.id
        WHERE o.id = $orderId";
        
$orderResult = mysqli_query($connection, $sql);
$orderData = mysqli_fetch_assoc($orderResult);

$sql = "SELECT d.id, d.name, d.price, od.quantity
        FROM order_dishes od
        JOIN dishes d ON od.dish_id = d.id
        WHERE od.order_id = $orderId";
        
$dishesResult = mysqli_query($connection, $sql);

$totalAmount = 0;
$dishesList = [];
if ($dishesResult) {
    while($dish = mysqli_fetch_assoc($dishesResult)) {
        $dishTotal = $dish['price'] * $dish['quantity'];
        $totalAmount += $dishTotal;
        $dishesList[] = $dish;
    }
}

/
$allDishesResult = mysqli_query($connection, "SELECT * FROM dishes ORDER BY name");
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $editMode ? 'Редактирование' : ' Детали'; ?> заказа </title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1><?php echo $editMode ? 'Редактирование' : 'Детали'; ?> заказа #<?php echo $orderData['id']; ?></h1>
            <p><?php echo $editMode ? 'Изменение состава заказа' : 'Полная информация о заказе'; ?></p>
        </header>
        
        <nav class="nav">
            <a href="index.php"> Главная</a>
            <a href="orders.php"> Назад к заказам</a>
            <?php if (!$editMode): ?>
                <a href="orderDetails.php?id=<?php echo $orderId; ?>&edit=true" class="btn"> Редактировать заказ</a>
            <?php endif; ?>
            <a href="createOrder.php" class="btn">Новый заказ</a>
        </nav>
        
        <div class="card">
            <h2>Информация о заказе</h2>
            <div class="orderInfo">
                <p><strong>Номер заказа:</strong> #<?php echo $orderData['id']; ?></p>
                <p><strong>Клиент:</strong> <?php echo htmlspecialchars($orderData['clientName']); ?></p>
                <p><strong>Телефон:</strong> <?php echo htmlspecialchars($orderData['phone'] ?? 'Не указан'); ?></p>
                <p><strong>Дата создания:</strong> <?php echo $orderData['createdAt']; ?></p>
            </div>
        </div>
        
        <div class="card">
            <h2>Состав заказа</h2>
            <?php if ($editMode): ?>
            
                <form id="editOrderForm">
                    <div class="checkboxGroup">
                        <?php 
                        mysqli_data_seek($allDishesResult, 0);
                        while($dish = mysqli_fetch_assoc($allDishesResult)): 
                            $isChecked = false;
                            foreach($dishesList as $orderDish) {
                                if ($orderDish['id'] == $dish['id']) {
                                    $isChecked = true;
                                    break;
                                }
                            }
                        ?>
                        <div class="checkboxItem">
                            <input type="checkbox" id="edit_dish_<?php echo $dish['id']; ?>" 
                                   name="dishIds[]" value="<?php echo $dish['id']; ?>"
                                   <?php echo $isChecked ? 'checked' : ''; ?>>
                            <label for="edit_dish_<?php echo $dish['id']; ?>">
                                <?php echo htmlspecialchars($dish['name']); ?>
                                <span class="price"><?php echo number_format($dish['price'], 2); ?> ₽</span>
                            </label>
                        </div>
                        <?php endwhile; ?>
                    </div>
                    
                    <div class="formActions">
                        <button type="button" onclick="updateOrder(<?php echo $orderId; ?>)" 
                                class="btn btn-large">Сохранить изменения</button>
                        <a href="orderDetails.php?id=<?php echo $orderId; ?>" 
                           class="btn btn-secondary"> Отмена</a>
                    </div>
                </form>
            <?php else: ?>
                <?php if (!empty($dishesList)): ?>
                    <table>
                        <tr>
                            <th>Блюдо</th>
                            <th>Количество</th>
                            <th>Цена за шт.</th>
                            <th>Сумма</th>
                        </tr>
                        <?php foreach($dishesList as $dish): 
                            $itemTotal = $dish['price'] * $dish['quantity'];
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($dish['name']); ?></td>
                            <td><?php echo $dish['quantity']; ?> шт.</td>
                            <td><?php echo number_format($dish['price'], 2); ?> ₽</td>
                            <td><?php echo number_format($itemTotal, 2); ?> ₽</td>
                        </tr>
                        <?php endforeach; ?>
                        <tr class="totalRow">
                            <td colspan="3"><strong>ИТОГО:</strong></td>
                            <td><strong><?php echo number_format($totalAmount, 2); ?> ₽</strong></td>
                        </tr>
                    </table>
                <?php else: ?>
                    <p>В заказе нет блюд</p>
                <?php endif; ?>
            <?php endif; ?>
        </div>
        
        <div class="actions">
            <?php if ($editMode): ?>
                <a href="orderDetails.php?id=<?php echo $orderId; ?>" class="btn">← Назад к просмотру</a>
            <?php else: ?>
                <a href="orders.php" class="btn">← Назад к заказам</a>
            <?php endif; ?>
            <button onclick="deleteOrder(<?php echo $orderId; ?>)" 
                    class="btn btn-danger">Удалить заказ</button>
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
                    window.location.href = 'orders.php';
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
    
    function updateOrder(orderId) {
        const form = document.getElementById('editOrderForm');
        const dishCheckboxes = form.querySelectorAll('input[name="dishIds[]"]:checked');
        const dishIds = Array.from(dishCheckboxes).map(cb => cb.value);
        
        if (dishIds.length === 0) {
            alert('Выберите хотя бы одно блюдо!');
            return;
        }
        
        if (confirm('Обновить состав заказа?')) {
            fetch('api/updateOrder.php', {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ 
                    orderId: orderId,
                    dishIds: dishIds 
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Заказ успешно обновлен!');
                    window.location.href = 'orderDetails.php?id=' + orderId;
                } else {
                    alert('Ошибка: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Ошибка при обновлении заказа');
            });
        }
    }
    </script>
</body>
</html>
<?php mysqli_close($connection); ?>