<?php
require_once 'core.php';
if(isset($_SESSION['user'])) {
    header('Location: index.php');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация</title>
</head>
<body>
    <form action="register.php" method="post">
        <h2>Регистрация в системе</h2>
        <input type="text" name="login" placeholder="Логин" required><br>
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="text" name="phone" placeholder="Телефон" required><br>
        <input type="text" name="fullname" placeholder="ФИО" required><br>
        <input type="password" name="password" placeholder="Пароль" required><br>
        <button type="submit">Зарегистрироваться</button>
    </form>
</body>
</html>