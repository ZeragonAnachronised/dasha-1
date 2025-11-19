<?php
require_once 'core.php';
if(isset($_POST['email']) && isset($_POST['password'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = $link->query("SELECT * FROM users WHERE `email` = '$email' AND `password` = '$password'");
    if($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        $_SESSION['user'] = $user;
        header('Location: index.php');
    } else {
        header('Location: log.php');
    }
}
header('Location: log.php');
?>