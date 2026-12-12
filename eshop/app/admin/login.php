<?php
require_once 'core/init.php';

$login = Cleaner::str($_POST['login'] ?? '');
$password = $_POST['password'] ?? '';

$user = new User($login);

try{
    $found = Eshop::userGet($user);
    if(password_verify($password, $found->password)){
        Eshop::logIn($found);
        header('Location: /admin');
        exit;
    } else {
        echo 'Неверный логин или пароль';
    }
} catch(Exception $e){
    echo 'Неверный логин или пароль';
}
