<?php
$numbers = [10, 15, 8, 22, 7, 55, 47];

$max = $numbers[0];
foreach ($numbers as $number) {
    if ($number > $max) {
        $max = $number;
    }
}

echo $max;
