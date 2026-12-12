<?php
require_once 'core/init.php';
?>
<div class="card">
    <div class="card-header">
        <h1 class="mb-0">Администрирование магазина</h1>
    </div>
    <p>Привет, <strong><?= htmlspecialchars($_SESSION['login'] ?? 'админ') ?></strong>!</p>
    <p>Выберите действие:</p>
    <div class="admin-grid">
        <a href="/catalog" class="admin-tile">
            <span class="tile-icon"></span>
            <span>Каталог товаров</span>
        </a>
        <a href="/admin/add_item_to_catalog" class="admin-tile">
            <span class="tile-icon"></span>
            <span>Добавить товар</span>
        </a>
        <a href="/admin/orders" class="admin-tile">
            <span class="tile-icon"></span>
            <span>Заказы</span>
        </a>
        <a href="/admin/create_user" class="admin-tile">
            <span class="tile-icon"></span>
            <span>Добавить пользователя</span>
        </a>
        <a href="/admin/logout" class="admin-tile">
            <span class="tile-icon"></span>
            <span>Выйти</span>
        </a>
    </div>
</div>
