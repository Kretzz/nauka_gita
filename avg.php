<?php

function srednia(array $liczby): float
{
    if (count($liczby) === 0) {
        return 0.0;
    }
    return array_sum($liczby) / count($liczby);
}

echo srednia([2, 4, 6]) . PHP_EOL;
