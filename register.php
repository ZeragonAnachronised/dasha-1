<?php
require_once 'core.php';
if(isset($_POST['email']) && isset($_POST['password']) && isset($_POST['login']) && isset($_POST['phone']) && isset($_POST['fullname'])) {
    $login = $_POST['login'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $fullname = $_POST['fullname'];
    $password = $_POST['password'];
    $exists = $link->query("SELECT * FROM users WHERE `email` = '$email'");
    if($exists->num_rows > 0) {
        header('Location: reg.php');
        exit();
    }
    $link->query("INSERT INTO users (`login`, `email`, `phone`, `full_name`, `password`) VALUES ('$login', '$email', '$phone', '$fullname', '$password')");
    header('Location: log.php');
} else {
    header('Location: reg.php');
    
}