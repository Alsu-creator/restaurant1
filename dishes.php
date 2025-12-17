<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['addDish'])) {
    $dishName = mysqli_real_escape_string($connection, $_POST['dishName']);
    $dishPrice = floatval($_POST['dishPrice']);
    
    if (!empty($dishName) && $dishPrice > 0) {
        $sql = "INSERT INTO dishes (name, price) VALUES ('$dishName', $dishPrice)";
        mysqli_query($connection, $sql);
        header("Location: dishes.php");
        exit();
    }
}

$sql = "SELECT * FROM dishes ORDER BY name";
$result = mysqli_query($connection, $sql);
$dishes = [];
while($row = mysqli_fetch_assoc($result)) {
    $dishes[] = $row;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Меню </title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1> Управление меню</h1>
         
        </header>
        
        <nav class="nav">
            <a href="index.php"> Главная</a>
            <a href="clients.php"> Клиенты</a>
            <a href="dishes.php" class="active"> Меню</a>
            <a href="orders.php"> Заказы</a>
            <a href="createOrder.php" class="btn">Новый заказ</a>
        </nav>
        
        <div class="card">
            <h2>Добавить новое блюдо</h2>
            <form method="POST" action="">
                <div class="formRow">
                    <div class="formGroup" style="flex: 2;">
                        <label for="dishName">Название блюда *</label>
                        <input type="text" id="dishName" name="dishName" required placeholder="Пицца Маргарита">
                    </div>
                    <div class="formGroup" style="flex: 1;">
                        <label for="dishPrice">Цена *</label>
                        <input type="number" id="dishPrice" name="dishPrice" step="0.01" min="0.01" required placeholder="450.00">
                    </div>
                    <div class="formGroup" style="flex: 0;">
                        <label>&nbsp;</label>
                        <button type="submit" name="addDish" class="btn">Добавить блюдо</button>
                    </div>
                </div>
            </form>
        </div>
        
        <div class="card">
            <h2>Текущее меню</h2>
            <?php if (!empty($dishes)): ?>
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Название</th>
                        <th>Цена</th>
                        <th>Действия</th>
                    </tr>
                    <?php foreach($dishes as $dish): ?>
                    <tr>
                        <td><?php echo $dish['id']; ?></td>
                        <td><?php echo htmlspecialchars($dish['name']); ?></td>
                        <td class="price"><?php echo number_format($dish['price'], 2); ?> ₽</td>
                        <td>
                            <div class="actionButtons">
                                <a href="editDish.php?id=<?php echo $dish['id']; ?>" 
                                   class="btn btn-secondary"> Редактировать</a>
                                <button onclick="deleteDish(<?php echo $dish['id']; ?>)" 
                                        class="btn btn-danger"> Удалить</button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            <?php else: ?>
                <p>Меню пустое. </p>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
    function deleteDish(dishId) {
        if (confirm('Удалить блюдо из меню?')) {
            fetch('api/deleteDish.php', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ dishId: dishId })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Блюдо успешно удалено!');
                    location.reload();
                } else {
                    alert('Ошибка: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Ошибка при удалении блюда');
            });
        }
    }
    </script>
</body>
</html>
<?php mysqli_close($connection); ?>