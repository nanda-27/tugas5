<?php

function kelilingPersegiPanjang(float $p, float $l): float {
    return 2 * ($p + $l);
}

$p = 12;
$l = 7;
echo "Keliling persegi panjang = " . kelilingPersegiPanjang($p, $l);

