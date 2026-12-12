<?php
require_once 'core/init.php';
?>
<div class="card form-card">
    <h1 class="text-center mb-2">Вход в админку</h1>
    <p class="text-center text-muted mb-2">Введите логин и пароль</p>

    <form action="/login" method="post">
        <div class="form-group">
            <label for="login">Логин</label>
            <input type="text" id="login" name="login" placeholder="admin" required>
        </div>
        <div class="form-group">
            <label for="password">Пароль</label>
            <input type="password" id="password" name="password" placeholder="" required>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary" style="flex:1">Войти</button>
            <a href="/catalog" class="btn btn-outline" style="flex:1">Назад</a>
        </div>
    </form>
</div>
