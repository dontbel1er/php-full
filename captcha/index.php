<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Капча</title>
</head>
<body>
    <h1>Введите текст с картинки</h1>

    <img src="captcha.php" alt="captcha">

    <form method="post" action="check.php">
        <input type="text" name="answer" autocomplete="off">
        <button type="submit">Проверить</button>
    </form>
</body>
</html> 