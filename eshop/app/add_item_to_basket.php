<?php
require_once 'core/init.php';

$id = Cleaner::uint($_GET['id'] ?? 0);
if($id){
    Eshop::addItemToBasket($id);
}
header('Location: /catalog');
exit;
