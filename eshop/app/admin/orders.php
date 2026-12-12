<?php
require_once 'core/init.php';

$orders = iterator_to_array(Eshop::getOrders());
?>
<div class="card">
    <div class="card-header">
        <h1 class="mb-0">Поступившие заказы</h1>
        <a href="/admin" class="btn btn-outline btn-sm">← В админку</a>
    </div>

    <?php if(empty($orders)): ?>
        <div class="empty-state">
            <h2>Заказов пока нет</h2>
            <p>Здесь будут отображаться заказы покупателей.</p>
        </div>
    <?php else: ?>
        <?php foreach($orders as $orderRow): ?>
            <?php
                $order = new Order($orderRow['customer'], $orderRow['email'], $orderRow['phone'], $orderRow['address'], $orderRow['order_id'], (int)$orderRow['created']);
                $items = Eshop::getOrderedItems($order->id);
                $total = 0;
                foreach($items as $item) {
                    $total += $item['book']->price * $item['quantity'];
                }
            ?>
            <div class="card order-card">
                <h2>Заказ № <?= Cleaner::str($order->id) ?></h2>
                <div class="order-meta">
                    <p><b>Заказчик:</b> <?= Cleaner::str($order->customer) ?></p>
                    <p><b>Email:</b> <?= Cleaner::str($order->email) ?></p>
                    <p><b>Телефон:</b> <?= Cleaner::str($order->phone) ?></p>
                    <p><b>Адрес:</b> <?= Cleaner::str($order->address) ?></p>
                    <p><b>Дата:</b> <?= date('d.m.Y H:i', $order->created) ?></p>
                </div>

                <h3>Купленные товары:</h3>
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
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; foreach($items as $item): ?>
                                <tr>
                                    <td><?= $i++ ?></td>
                                    <td><?= Cleaner::str($item['book']->title) ?></td>
                                    <td><?= Cleaner::str($item['book']->author) ?></td>
                                    <td><?= (int)$item['book']->pubyear ?></td>
                                    <td><?= number_format((float)$item['book']->price, 2, ',', ' ') ?></td>
                                    <td class="text-center"><?= (int)$item['quantity'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <p class="text-right mb-0"><strong>Итого: <?= number_format($total, 2, ',', ' ') ?> руб.</strong></p>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
