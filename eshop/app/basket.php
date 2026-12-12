<?php
require_once 'core/init.php';

$books = Eshop::getItemsFromBasket();
?>
<div class="card">
    <div class="card-header">
        <h1 class="mb-0">Ваша корзина</h1>
        <a href="/catalog" class="btn btn-outline btn-sm">Вернуться в каталог</a>
    </div>

    <?php if(empty($books)): ?>
        <div class="empty-state">
            <h2>Корзина пуста</h2>
            <p>Добавьте товары из каталога, чтобы оформить заказ.</p>
            <div class="mt-2">
                <a href="/catalog" class="btn btn-primary">Перейти в каталог</a>
            </div>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>N п/п</th>
                        <th>Название</th>
                        <th>Автор</th>
                        <th>Год издания</th>
                        <th>Цена, руб.</th>
                        <th class="text-center">Кол-во</th>
                        <th class="text-center">Удалить</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; foreach($books as $book): ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= Cleaner::str($book->title) ?></td>
                            <td><?= Cleaner::str($book->author) ?></td>
                            <td><?= (int)$book->pubyear ?></td>
                            <td><?= number_format((float)$book->price, 2, ',', ' ') ?></td>
                            <td class="text-center"><?= (int)Basket::getItems()[$book->id] ?></td>
                            <td class="text-center actions">
                                <a href="/remove_item_from_basket?id=<?= (int)$book->id ?>" class="btn btn-danger btn-sm">Удалить</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <p class="text-right mb-2"><strong>Итого: <?= number_format(Basket::total($books), 2, ',', ' ') ?> руб.</strong></p>
        <div class="text-right">
            <a href="/create_order" class="btn btn-secondary">Оформить заказ</a>
        </div>
    <?php endif; ?>
</div>
