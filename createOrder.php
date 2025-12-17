<?php
require_once 'config.php';


if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['createOrder'])) {
    $clientId = intval($_POST['clientId']);
    $dishIds = $_POST['dishIds'] ?? [];
    
    if ($clientId > 0 && !empty($dishIds)) {
        $sql = "INSERT INTO orders (client_id) VALUES ($clientId)";
        if (mysqli_query($connection, $sql)) {
            $orderId = mysqli_insert_id($connection);
            
            foreach ($dishIds as $dishId) {
                $dishId = intval($dishId);
                if ($dishId > 0) {
                    $sql = "INSERT INTO order_dishes (order_id, dish_id) VALUES ($orderId, $dishId)";
                    mysqli_query($connection, $sql);
                }
            }
            
            header("Location: orderDetails.php?id=$orderId");
            exit();
        } else {
            $errorMessage = "Ошибка создания заказа: " . mysqli_error($connection);
        }
    } else {
        $errorMessage = "Выберите клиента и хотя бы одно блюдо!";
    }
}

$clientsResult = mysqli_query($connection, "SELECT * FROM clients ORDER BY name");
$dishesResult = mysqli_query($connection, "SELECT * FROM dishes ORDER BY name");
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Новый заказ </title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Создание нового заказа</h1>
          
        </header>
        
        <nav class="nav">
            <a href="index.php"> Главная</a>
            <a href="clients.php">Клиенты</a>
            <a href="dishes.php"> Меню</a>
            <a href="orders.php">Заказы</a>
            <a href="createOrder.php" class="btn" style="background: #333; color: white;">Новый заказ</a>
        </nav>
        
        <?php if (isset($errorMessage)): ?>
            <div class="alert"><?php echo $errorMessage; ?></div>
        <?php endif; ?>
        
        <div class="card">
            <form method="POST" action="">
                <div class="formGroup">
                    <label for="clientId" class="required">Выберите клиента</label>
                    <select id="clientId" name="clientId" required>
                        <option value="">-- Выберите клиента --</option>
                        <?php while($client = mysqli_fetch_assoc($clientsResult)): ?>
                        <option value="<?php echo $client['id']; ?>">
                            <?php echo htmlspecialchars($client['name']); ?> 
                            (<?php echo htmlspecialchars($client['phone'] ?? 'без телефона'); ?>)
                        </option>
                        <?php endwhile; ?>
                    </select>
                    <p style="margin-top: 5px; color: #666; font-size: 0.9em;">
                        Клиента нет в списке? <a href="clients.php">Добавьте нового</a>
                    </p>
                </div>
                
                <div class="formGroup">
                    <label for="dishIds" class="required">Выберите блюда</label>
                    <div class="checkboxGroup" id="dishesContainer">
                        <?php 
                        mysqli_data_seek($dishesResult, 0);
                        while($dish = mysqli_fetch_assoc($dishesResult)): 
                        ?>
                        <div class="checkboxItem">
                            <input type="checkbox" id="dish_<?php echo $dish['id']; ?>" 
                                   name="dishIds[]" value="<?php echo $dish['id']; ?>">
                            <label for="dish_<?php echo $dish['id']; ?>">
                                <?php echo htmlspecialchars($dish['name']); ?>
                                <span class="price"><?php echo number_format($dish['price'], 2); ?> ₽</span>
                            </label>
                        </div>
                        <?php endwhile; ?>
                    </div>
                </div>
                
                <button type="submit" name="createOrder" class="btn btnLarge">Создать заказ</button>
            </form>
        </div>
    </div>
</body>
</html>
<?php mysqli_close($connection); ?>