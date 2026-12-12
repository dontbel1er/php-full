<?php
require_once 'core/init.php';

$login = Cleaner::str($_POST['login'] ?? '');
$password = $_POST['password'] ?? '';
$email = Cleaner::str($_POST['email'] ?? '');

$user = new User($login, $password, $email);

try{
    Eshop::userAdd($user);
    header('Location: /admin');
    exit;
} catch(Exception $e){
    echo 'Ошибка при добавлении пользователя: ' . $e->getMessage();
}
