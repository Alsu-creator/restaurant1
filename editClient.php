<?php
require_once 'config.php';

if (!isset($_GET['id'])) {
    header("Location: clients.php");
    exit();
}

$clientId = intval($_GET['id']);

$sql = "SELECT * FROM clients WHERE id = $clientId";
$result = mysqli_query($connection, $sql);
$clientData = mysqli_fetch_assoc($result);

if (!$clientData) {
    header("Location: clients.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['updateClient'])) {
    $clientName = mysqli_real_escape_string($connection, $_POST['clientName']);
    $clientPhone = mysqli_real_escape_string($connection, $_POST['clientPhone']);
    
    if (!empty($clientName)) {
        $updateSql = "UPDATE clients SET name = '$clientName', phone = '$clientPhone' WHERE id = $clientId";
        
        if (mysqli_query($connection, $updateSql)) {
            $successMessage = "Данные клиента успешно обновлены!";
            $clientData['name'] = $clientName;
            $clientData['phone'] = $clientPhone;
        } else {
            $errorMessage = "Ошибка при обновлении: " . mysqli_error($connection);
        }
    } else {
        $errorMessage = "Имя клиента обязательно для заполнения!";
    }
}

$orderCountSql = "SELECT COUNT(*) as orderCount FROM orders WHERE client_id = $clientId";
$orderCountResult = mysqli_query($connection, $orderCountSql);
$orderCount = $orderCountResult ? mysqli_fetch_assoc($orderCountResult)['orderCount'] : 0;
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редактирование клиента </title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Редактирование клиента</h1>
          
        </header>
        
        <nav class="nav">
            <a href="index.php"> Главная</a>
            <a href="clients.php"> Назад к клиентам</a>
            <a href="createOrder.php" class="btn"> Новый заказ</a>
        </nav>
        
        <?php if (isset($successMessage)): ?>
            <div class="alert success"><?php echo $successMessage; ?></div>
        <?php endif; ?>
        
        <?php if (isset($errorMessage)): ?>
            <div class="alert"><?php echo $errorMessage; ?></div>
        <?php endif; ?>
        
        <div class="card">
            <h2>Редактирование данных клиента #<?php echo $clientData['id']; ?></h2>
            <form method="POST" action="">
                <div class="formGroup">
                    <label for="clientName">Имя клиента *</label>
                    <input type="text" id="clientName" name="clientName" 
                           value="<?php echo htmlspecialchars($clientData['name']); ?>" 
                           required placeholder="Иван Иванов">
                </div>
                
                <div class="formGroup">
                    <label for="clientPhone">Телефон</label>
                    <input type="tel" id="clientPhone" name="clientPhone" 
                           value="<?php echo htmlspecialchars($clientData['phone'] ?? ''); ?>" 
                           placeholder="+7 999 123-45-67">
                </div>
                
                <div class="formActions">
                    <button type="submit" name="updateClient" class="btn btn-large"> Сохранить изменения</button>
                    <a href="clients.php" class="btn btn-secondary"> Отмена</a>
                </div>
            </form>
        </div>
        
        <div class="card">
            <h2>Информация о клиенте</h2>
            <div class="infoCard">
                <p><strong>ID клиента:</strong> <?php echo $clientData['id']; ?></p>
                <p><strong>Дата регистрации:</strong> <?php echo date('d.m.Y H:i'); ?></p>
                <p><strong>Всего заказов:</strong> 
                    <?php 
                    $orderCountSql = "SELECT COUNT(*) as orderCount FROM orders WHERE clientId = $clientId";
                    $orderCountResult = mysqli_query($connection, $orderCountSql);
                    $orderCount = mysqli_fetch_assoc($orderCountResult)['orderCount'];
                    echo $orderCount;
                    ?>
                </p>
            </div>
        </div>
        
        <div class="actions">
            <a href="clients.php" class="btn"> Назад к списку клиентов</a>
            <button onclick="deleteClient(<?php echo $clientId; ?>)" 
                    class="btn btn-danger">Удалить клиента</button>
        </div>
    </div>
    
    <script>
    function deleteClient(clientId) {
        if (confirm('Удалить этого клиента?')) {
            fetch('api/deleteClient.php', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ clientId: clientId })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Клиент успешно удален!');
                    window.location.href = 'clients.php';
                } else {
                    alert('Ошибка: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Ошибка при удалении клиента');
            });
        }
    }
    </script>
</body>
</html>
<?php mysqli_close($connection); ?>