<?php
/**
 * Фоновые формы секции (Aardvark style).
 * Inline SVG: крупные абстрактные кляксы за контентом.
 * Основная форма наследует цвет через currentColor (--bg-shape у класса секции),
 * малая форма всегда акцентная (--bg-accent).
 *
 * Ожидает переменные из app/__header.php: $bgClass, $accent.
 */
$bgClass = $bgClass ?? 'is--bg-yellow';
$accent  = $accent  ?? '#F9A220';
?>
<div class="page-bg" aria-hidden="true">

    <!-- Широкая версия -->
    <svg class="page-bg__svg is--desktop" viewBox="0 0 1920 1403" preserveAspectRatio="xMidYMid slice" focusable="false">
        <g class="blob blob--a">
            <path fill="currentColor" d="M-240 60C-60-140 320-180 520-20c180 140 140 380-50 490C260 590-20 540-160 380c-110-130-180-190-80-320Z"/>
        </g>
        <g class="blob blob--b">
            <path fill="currentColor" d="M1420 980c160-100 410-80 530 70 110 130 50 310-130 350-190 40-380-40-430-200-40-120-50-170 30-220Z"/>
        </g>
        <g class="blob blob--c">
            <path fill="<?= htmlspecialchars($accent, ENT_QUOTES) ?>" d="M1490 170c90-50 210-20 240 80 25 90-50 180-160 165-100-15-150-195-80-245Z"/>
        </g>
    </svg>

    <!-- Узкая версия -->
    <svg class="page-bg__svg is--mobile" viewBox="0 0 402 874" preserveAspectRatio="xMidYMid slice" focusable="false">
        <g class="blob blob--a">
            <path fill="currentColor" d="M-80 40c60-90 190-110 240-20 45 80 0 180-100 190-90 10-170-70-160-120 5-25-5-35 20-50Z"/>
        </g>
        <g class="blob blob--b">
            <path fill="currentColor" d="M290 600c60-30 130 0 145 80 13 75-45 140-125 142-80 2-130-62-115-132 13-60 45-75 95-90Z"/>
        </g>
        <g class="blob blob--c">
            <path fill="<?= htmlspecialchars($accent, ENT_QUOTES) ?>" d="M300 250c45-22 88 8 90 50 2 42-40 72-78 60-37-12-44-92-12-110Z"/>
        </g>
    </svg>

</div>
