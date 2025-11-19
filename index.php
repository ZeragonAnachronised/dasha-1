<?php
require_once 'core.php';
$cars = $link->query("SELECT * FROM cars");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Едем, но это не точно</title>
</head>
<body>
    <h1>Добро пожаловать!</h1>
    <?php
    if (isset($_SESSION['user'])) {
        echo "<p>Здравствуйте, " . htmlspecialchars($_SESSION['user']) . "! Вы вошли в систему.</p><br><a href='logout.php'>Выйти</a>";
    } else {
        echo "<p>Пожалуйста, войдите, чтобы продолжить.</p><br><a href='login.php'>Войти</a> | <a href='register.php'>Регистрация</a>";
    }
    ?>
    <h2>Доступные автомобили для тест-драйва:</h2>
    <ul>
        <?php
        while ($car = $cars->fetch_assoc()) {
            echo "<li>" . htmlspecialchars($car['brand']) . " " . htmlspecialchars($car['model']) .
            " (<form action='order.php' method='post'><input type='datetime-local' name='test_drive_time' required><input type='hidden' name='car_id' value='" .
            htmlspecialchars($car['id']) .
            "'><button type='submit'>Заказать тест-драйв</button></form>)</li>";
        }
        ?>
    </ul>

    <?php
    if (isset($_SESSION['user']) && $_SESSION['user']['role'] == 2) {
        echo "<h2>Административные функции:</h2>";
        echo "<a href='admin.php'>Админ панель</a><br>";
    }
    ?>

</body>
</html>