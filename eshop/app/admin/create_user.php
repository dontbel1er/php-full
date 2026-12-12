<div class="card form-card">
    <h1 class="text-center mb-2">Добавить пользователя</h1>
    <p class="text-center mb-2"><a href="/admin">← Назад в админку</a></p>

    <form action="/admin/save_user" method="post">
        <div class="form-group">
            <label for="login">Логин</label>
            <input type="text" id="login" name="login" placeholder="login" required>
        </div>
        <div class="form-group">
            <label for="password">Пароль</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="user@example.com" required>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary" style="flex:1">Создать</button>
            <a href="/admin" class="btn btn-outline" style="flex:1">Отмена</a>
        </div>
    </form>
</div>
