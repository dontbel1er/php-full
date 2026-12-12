<?php
ini_set('display_errors', 0);
ini_set('log_errors', 1);
session_start();

$chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
$length = 5;
$text = '';

for ($i = 0; $i < $length; $i++) {
    $text .= $chars[random_int(0, strlen($chars) - 1)];
}

$_SESSION['captcha'] = $text;

$width = 300;
$height = 100;

$src = imagecreatefromjpeg(__DIR__ . '/noise.jpg');

$img = imagecreatetruecolor($width, $height);

imagecopyresampled(
    $img, $src,
    0, 0, 0, 0,
    $width, $height,
    imagesx($src), imagesy($src)
);
imagedestroy($src);

$color = imagecolorallocate($img, 0, 0, 0);

$font = __DIR__ . '/arial.ttf';
$fontSize = 24;
$x = 30;

for ($i = 0; $i < $length; $i++) {
    $angle = random_int(-15, 15);
    $y = random_int(65, 85);
    imagettftext($img, $fontSize, $angle, $x, $y, $color, $font, $text[$i]);
    $x += 50;
}

header('Content-Type: image/jpeg');
imagejpeg($img);
imagedestroy($img);