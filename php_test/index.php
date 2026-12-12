<?php
//ЗАДАНИЕ 1
echo "ЧЕГО СКАЗАТЬ-ТО ХОТЕЛ, МИЛОК?!\n";

$count = 0;

while (true) {
    echo "> ";
    $input = trim(fgets(STDIN));

    if ($input === "ПОКА!") {
        $count++;
        if ($count === 3) {
            echo "ДО СВИДАНИЯ, МИЛЫЙ!\n";
            break;
        }
    }

    if (str_ends_with($input, "!")) {
        $year = random_int(1930, 1950);
        echo "НЕТ, НИ РАЗУ С $year ГОДА!\n";
    } else {
        echo "АСЬ?! ГОВОРИ ГРОМЧЕ, ВНУЧЕК!\n";
    }
}

