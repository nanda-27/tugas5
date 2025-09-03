<?php

function kelilingPersegi(float $s): float {
    return 4 * $s;
}

$s = 9;
echo "Keliling persegi = " . kelilingPersegi($s);
