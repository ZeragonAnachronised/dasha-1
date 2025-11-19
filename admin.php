<?php
require_once 'core.php';
$orders = $link->query("SELECT * FROM orders");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ панель</title>
</head>
<body>
    <h1>Административная панель</h1>
    <h2>Заказы на тест-драйв:</h2>
    <ul>
        <?php
        while ($order = $orders->fetch_assoc()) {
            echo "<li>Заказ #" . htmlspecialchars($order['id']) . ": Пользователь ID " . htmlspecialchars($order['user_id']) .
            " заказал автомобиль ID " . htmlspecialchars($order['car_id']) . " на " . htmlspecialchars($order['adatetime']) . " с оплатой " . htmlspecialchars($order['pay']) . "</li>";
        }
        ?>
    </ul>
</body>
</html>