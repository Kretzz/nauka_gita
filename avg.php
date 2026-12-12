<?php

function srednia(array $liczby): float
{
    if (count($liczby) === 0) {
        return 0.0;
    }
    return array_sum($liczby) / count($liczby);
}

echo srednia([2, 4, 6]) . PHP_EOL;

function srednia_wazona(float $a, float $b): float
{
    $wagaA = 9;
    $wagaB = 1;
    return ($a * $wagaA + $b * $wagaB) / ($wagaA + $wagaB);
}

echo srednia_wazona(4, 5) . PHP_EOL;
