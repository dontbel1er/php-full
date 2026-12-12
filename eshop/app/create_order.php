<?php
require_once 'core/init.php';
?>
<div class="card form-card">
    <h1 class="text-center mb-2">Оформление заказа</h1>
    <p class="text-center text-muted mb-2">Пожалуйста, заполните контактные данные</p>

    <form action="/save_order" method="post">
        <div class="form-group">
            <label for="customer">Заказчик</label>
            <input type="text" id="customer" name="customer" placeholder="Иванов Иван Иванович" required>
        </div>
        <div class="form-group">
            <label for="email">Email заказчика</label>
            <input type="email" id="email" name="email" placeholder="ivan@example.com" required>
        </div>
        <div class="form-group">
            <label for="phone">Телефон для связи</label>
            <input type="text" id="phone" name="phone" placeholder="+7 (900) 123-45-67" required>
        </div>
        <div class="form-group">
            <label for="address">Адрес доставки</label>
            <input type="text" id="address" name="address" placeholder="г. Москва, ул. Ленина, д. 1, кв. 10" required>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary" style="flex:1">Заказать</button>
            <a href="/basket" class="btn btn-outline" style="flex:1">Отмена</a>
        </div>
    </form>
</div>
