<?php
session_start();

$answer = trim($_POST['answer'] ?? '');
$expected = $_SESSION['captcha'] ?? '';

if ($expected !== '' && strtoupper($answer) === $expected) {
    echo "Верно!";
} else {
    echo "Неверно. Было: $expected, вы ввели: $answer";
}

echo '<br><a href="index.php">Попробовать снова</a>';