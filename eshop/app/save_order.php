<?php
require_once 'core/init.php';

$customer = Cleaner::str($_POST['customer'] ?? '');
$email = Cleaner::str($_POST['email'] ?? '');
$phone = Cleaner::str($_POST['phone'] ?? '');
$address = Cleaner::str($_POST['address'] ?? '');

$order = new Order($customer, $email, $phone, $address);

try{
    Eshop::saveOrder($order);
    header('Location: /catalog');
    exit;
} catch(Exception $e){
    echo 'Ошибка при сохранении заказа: ' . $e->getMessage();
}
