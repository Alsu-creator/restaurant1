<?php
require_once 'config.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_GET['id'])) {
    header("Location: dishes.php");
    exit();
}

$dishId = intval($_GET['id']);

$sql = "SELECT * FROM dishes WHERE id = $dishId";
$result = mysqli_query($connection, $sql);

if (!$result) {
    die("Ошибка запроса: " . mysqli_error($connection));
}

$dishData = mysqli_fetch_assoc($result);

if (!$dishData) {
    header("Location: dishes.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['updateDish'])) {
    $dishName = mysqli_real_escape_string($connection, $_POST['dishName']);
    $dishPrice = floatval($_POST['dishPrice']);
    
    if (!empty($dishName) && $dishPrice > 0) {
        $updateSql = "UPDATE dishes SET name = '$dishName', price = $dishPrice WHERE id = $dishId";
        
        if (mysqli_query($connection, $updateSql)) {
            $successMessage = "Блюдо успешно обновлено!";
          
            $dishData['name'] = $dishName;
            $dishData['price'] = $dishPrice;
        } else {
            $errorMessage = "Ошибка при обновлении: " . mysqli_error($connection);
        }
    } else {
        $errorMessage = "Название блюда и цена (больше 0) обязательны!";
    }
}

$orderCount = 0;
$orderCountSql = "SELECT COUNT(*) as orderCount FROM order_dishes WHERE dish_id = $dishId";
$orderCountResult = mysqli_query($connection, $orderCountSql);

if ($orderCountResult) {
    $row = mysqli_fetch_assoc($orderCountResult);
    $orderCount = $row ? $row['orderCount'] : 0;
} else {

    error_log("Ошибка запроса количества заказов: " . mysqli_error($connection));
    $orderCount = 0;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Редактирование блюда </title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1> Редактирование блюда</h1>
        
        </header>
        
        <nav class="nav">
            <a href="index.php"> Главная</a>
            <a href="dishes.php"> Назад к меню</a>
            <a href="createOrder.php" class="btn">Новый заказ</a>
        </nav>
        
        <?php if (isset($successMessage)): ?>
            <div class="alert success"><?php echo $successMessage; ?></div>
        <?php endif; ?>
        
        <?php if (isset($errorMessage)): ?>
            <div class="alert"><?php echo $errorMessage; ?></div>
        <?php endif; ?>
        
        <div class="card">
            <h2>Редактирование блюда #<?php echo $dishData['id']; ?></h2>
            <form method="POST" action="">
                <div class="formGroup">
                    <label for="dishName">Название блюда *</label>
                    <input type="text" id="dishName" name="dishName" 
                           value="<?php echo htmlspecialchars($dishData['name']); ?>" 
                           required placeholder="Пицца Маргарита">
                </div>
                
                <div class="formGroup">
                    <label for="dishPrice">Цена *</label>
                    <div class="priceInputGroup">
                        <input type="number" id="dishPrice" name="dishPrice" 
                               value="<?php echo number_format($dishData['price'], 2); ?>" 
                               step="0.01" min="0.01" required placeholder="450.00">
                        <span class="currency">₽</span>
                    </div>
                </div>
                
                <div class="formActions">
                    <button type="submit" name="updateDish" class="btn btnLarge"> Сохранить изменения</button>
                    <a href="dishes.php" class="btn btnSecondary">Отмена</a>
                </div>
            </form>
        </div>
        
        <div class="card">
            <h2>Информация о блюде</h2>
            <div class="infoCard">
                <p><strong>ID блюда:</strong> <?php echo $dishData['id']; ?></p>
                <p><strong>Текущее название:</strong> <?php echo htmlspecialchars($dishData['name']); ?></p>
                <p><strong>Текущая цена:</strong> <?php echo number_format($dishData['price'], 2); ?> ₽</p>
                <p><strong>В заказах:</strong> 
                    <?php echo $orderCount; ?> раз
                </p>
            </div>
        </div>
        
        <div class="actions">
            <a href="dishes.php" class="btn">Назад к меню</a>
            <button onclick="deleteDish(<?php echo $dishId; ?>)" 
                    class="btn btnDanger">Удалить блюдо</button>
        </div>
    </div>
    
    <script>
    function deleteDish(dishId) {
        if (confirm('Удалить это блюдо?')) {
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
                    window.location.href = 'dishes.php';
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

    document.getElementById('dishPrice').addEventListener('blur', function(e) {
        let value = parseFloat(e.target.value);
        if (!isNaN(value) && value >= 0) {
            e.target.value = value.toFixed(2);
        }
    });
    </script>
</body>
</html>
<?php mysqli_close($connection); ?>