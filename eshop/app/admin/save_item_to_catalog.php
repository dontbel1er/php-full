<?php
require_once 'core/init.php';

$title = Cleaner::str($_POST['title'] ?? '');
$author = Cleaner::str($_POST['author'] ?? '');
$price = Cleaner::float($_POST['price'] ?? 0);
$pubyear = Cleaner::uint($_POST['pubyear'] ?? 0);

$book = new Book($title, $author, $price, $pubyear);

try{
    Eshop::addItemToCatalog($book);
    header('Location: /admin/add_item_to_catalog');
    exit;
} catch(Exception $e){
    echo 'Ошибка при добавлении товара: ' . $e->getMessage();
}
