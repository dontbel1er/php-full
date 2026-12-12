<?php
    header('Refresh: 3; url=/catalog');
    http_response_code(404);
?>
<div class="card empty-state">
    <h1 style="font-size:4rem; margin-bottom:8px;">404</h1>
    <h2>По этому адресу ничего нет :(</h2>
    <p>Через 3 секунды вы будете переадресованы на <a href="/catalog">каталог товаров</a>.</p>
</div>
