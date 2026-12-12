<div class="card form-card">
    <h1 class="text-center mb-2">Добавить товар в каталог</h1>
    <p class="text-center mb-2"><a href="/admin">← Назад в админку</a></p>

    <form action="/admin/save_item_to_catalog" method="post">
        <div class="form-group">
            <label for="title">Название</label>
            <input type="text" id="title" name="title" placeholder="Название книги" required>
        </div>
        <div class="form-group">
            <label for="author">Автор</label>
            <input type="text" id="author" name="author" placeholder="Фамилия И.О." required>
        </div>
        <div class="form-group">
            <label for="pubyear">Год издания</label>
            <input type="number" id="pubyear" name="pubyear" min="1000" max="<?= date('Y') ?>" placeholder="2024" required>
        </div>
        <div class="form-group">
            <label for="price">Цена (руб.)</label>
            <input type="text" id="price" name="price" placeholder="0.00" required>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary" style="flex:1">Добавить</button>
            <a href="/admin" class="btn btn-outline" style="flex:1">Отмена</a>
        </div>
    </form>
</div>
