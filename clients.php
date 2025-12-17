<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['addClient'])) {
    $clientName = mysqli_real_escape_string($connection, $_POST['clientName']);
    $clientPhone = mysqli_real_escape_string($connection, $_POST['clientPhone']);
    
    if (!empty($clientName)) {
        $sql = "INSERT INTO clients (name, phone) VALUES ('$clientName', '$clientPhone')";
        mysqli_query($connection, $sql);
        header("Location: clients.php");
        exit();
    }
}

$sql = "SELECT * FROM clients ORDER BY name";
$result = mysqli_query($connection, $sql);
$clients = [];
while($row = mysqli_fetch_assoc($result)) {
    $clients[] = $row;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Клиенты </title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Управление клиентами</h1>
        </header>
        
        <nav class="nav">
            <a href="index.php"> Главная</a>
            <a href="clients.php" class="active"> Клиенты</a>
            <a href="dishes.php"> Меню</a>
            <a href="orders.php"> Заказы</a>
            <a href="createOrder.php" class="btn"> Новый заказ</a>
        </nav>
        
        <div class="card">
            <h2>Добавить нового клиента</h2>
            <form method="POST" action="">
                <div class="formRow">
                    <div class="formGroup" style="flex: 2;">
                        <label for="clientName">Имя *</label>
                        <input type="text" id="clientName" name="clientName" required placeholder="Иван Иванов">
                    </div>
                    <div class="formGroup" style="flex: 1;">
                        <label for="clientPhone">Телефон</label>
                        <input type="tel" id="clientPhone" name="clientPhone" placeholder="+7 999 123-45-67">
                    </div>
                    <div class="formGroup" style="flex: 0;">
                        <label>&nbsp;</label>
                        <button type="submit" name="addClient" class="btn">Добавить клиента</button>
                    </div>
                </div>
            </form>
        </div>
        
        <div class="card">
            <h2>Список клиентов</h2>
            <?php if (!empty($clients)): ?>
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Имя</th>
                        <th>Телефон</th>
                        <th>Действия</th>
                    </tr>
                    <?php foreach($clients as $client): ?>
                    <tr>
                        <td><?php echo $client['id']; ?></td>
                        <td><?php echo htmlspecialchars($client['name']); ?></td>
                        <td><?php echo htmlspecialchars($client['phone'] ?? 'Не указан'); ?></td>
                        <td>
                            <button onclick="deleteClient(<?php echo $client['id']; ?>)" 
                                    class="btn btn-danger">Удалить</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            <?php else: ?>
                <p>Пока нет клиентов. Добавьте первого!</p>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
    function deleteClient(clientId) {
        if (confirm('Удалить клиента?')) {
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
                    location.reload();
                } else {
                    alert('Ошибка: ' + data.message);
         <?php
require_once 'config.php';


if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['addClient'])) {
    $clientName = mysqli_real_escape_string($connection, $_POST['clientName']);
    $clientPhone = mysqli_real_escape_string($connection, $_POST['clientPhone']);
    
    if (!empty($clientName)) {
        $sql = "INSERT INTO clients (name, phone) VALUES ('$clientName', '$clientPhone')";
        mysqli_query($connection, $sql);
        header("Location: clients.php");
        exit();
    }
}


$sql = "SELECT * FROM clients ORDER BY name";
$result = mysqli_query($connection, $sql);
$clients = [];
while($row = mysqli_fetch_assoc($result)) {
    $clients[] = $row;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Клиенты </title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1> Управление клиентами</h1>
           
        </header>
        
        <nav class="nav">
            <a href="index.php"> Главная</a>
            <a href="clients.php" class="active"> Клиенты</a>
            <a href="dishes.php"> Меню</a>
            <a href="orders.php"> Заказы</a>
            <a href="createOrder.php" class="btn">Новый заказ</a>
        </nav>
        
        <div class="card">
            <h2>Добавить нового клиента</h2>
            <form method="POST" action="">
                <div class="formRow">
                    <div class="formGroup" style="flex: 2;">
                        <label for="clientName">Имя *</label>
                        <input type="text" id="clientName" name="clientName" required placeholder="Иван Иванов">
                    </div>
                    <div class="formGroup" style="flex: 1;">
                        <label for="clientPhone">Телефон</label>
                        <input type="tel" id="clientPhone" name="clientPhone" placeholder="+7 999 123-45-67">
                    </div>
                    <div class="formGroup" style="flex: 0;">
                        <label>&nbsp;</label>
                        <button type="submit" name="addClient" class="btn">Добавить клиента</button>
                    </div>
                </div>
            </form>
        </div>
        
        <div class="card">
            <h2>Список клиентов</h2>
            <?php if (!empty($clients)): ?>
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Имя</th>
                        <th>Телефон</th>
                        <th>Действия</th>
                    </tr>
                    <?php foreach($clients as $client): ?>
                    <tr>
                        <td><?php echo $client['id']; ?></td>
                        <td><?php echo htmlspecialchars($client['name']); ?></td>
                        <td><?php echo htmlspecialchars($client['phone'] ?? 'Не указан'); ?></td>
                        <td>
                            <div class="actionButtons">
                                <a href="editClient.php?id=<?php echo $client['id']; ?>" 
                                   class="btn btn-secondary"> Редактировать</a>
                                <button onclick="deleteClient(<?php echo $client['id']; ?>)" 
                                        class="btn btn-danger"> Удалить</button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            <?php else: ?>
                <p>Пока нет клиентов. !</p>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
    function deleteClient(clientId) {
        if (confirm('Удалить клиента?')) {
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
                    location.reload();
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
<?php mysqli_close($connection); ?>       }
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