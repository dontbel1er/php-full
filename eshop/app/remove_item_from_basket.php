<?php
require_once 'core/init.php';

$id = Cleaner::uint($_GET['id'] ?? 0);
if($id){
    Eshop::removeItemFromBasket($id);
}
header('Location: /basket');
exit;
