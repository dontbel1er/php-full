<?php
// Цвет фоновых форм зависит от раздела: каталог — жёлтый, корзина — розовый и т.д.
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
if(str_starts_with($uri, '/admin')){
    $bgClass = 'is--bg-cream';
    $accent  = '#F9A220';
} elseif(str_starts_with($uri, '/basket')){
    $bgClass = 'is--bg-pink';
    $accent  = '#FF008C';
} elseif(str_starts_with($uri, '/create_order') || str_starts_with($uri, '/enter') || str_starts_with($uri, '/login')){
    $bgClass = 'is--bg-periwinkle';
    $accent  = '#FF008C';
} else {
    $bgClass = 'is--bg-yellow';
    $accent  = '#F9A220';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Книжный магазин</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@600;700&family=Inter+Tight:wght@400;500;600;700&family=Caveat:wght@600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/style.css?v=3">
</head>
<body>
<header class="site-header">
    <div class="container">
        <a href="/catalog" class="logo">Книжный магазин</a>
        <nav>
            <ul class="nav-links">
                <li><a href="/catalog">Каталог</a></li>
                <li><a href="/basket">Корзина <?= Basket::count() > 0 ? '<span class="badge">'.Basket::count().'</span>' : '' ?></a></li>
                <?php if(Eshop::isAdmin()): ?>
                    <li><a href="/admin">Админка</a></li>
                    <li><a href="/admin/logout">Выйти</a></li>
                <?php else: ?>
                    <li><a href="/enter">Войти</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>
<main class="page-content <?= $bgClass ?>">
    <?php require __DIR__ . '/__bg.php'; ?>
    <div class="container">
