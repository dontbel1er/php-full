<?php
require_once 'core/init.php';

$books = iterator_to_array(Eshop::getItemsFromCatalog());
?>
<p class="u-handwritten-regular catalog-note">свежий завоз — каждую пятницу</p>
<div class="card card--ears">
    <div class="card-header">
        <h1 class="mb-0">Каталог товаров</h1>
        <a href="/basket" class="btn btn-secondary btn-sm">Корзина (<?= Basket::count() ?>)</a>
    </div>

    <?php if(empty($books)): ?>
        <div class="empty-state">
            <h2>Каталог пуст</h2>
            <p>Пока в магазине нет ни одной книги. Добавьте товары через админку.</p>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Название</th>
                        <th>Автор</th>
                        <th>Год издания</th>
                        <th>Цена, руб.</th>
                        <th class="text-center">В корзину</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($books as $item): ?>
                        <tr>
                            <td><?= Cleaner::str($item['title']) ?></td>
                            <td><?= Cleaner::str($item['author']) ?></td>
                            <td><?= (int)$item['pubyear'] ?></td>
                            <td><?= number_format((float)$item['price'], 2, ',', ' ') ?></td>
                            <td class="text-center actions">
                                <a href="/add_item_to_basket?id=<?= (int)$item['id'] ?>" class="btn btn-primary btn-sm">Добавить</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
