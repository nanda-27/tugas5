<?php

function luasLingkaran(float $r): float {
    return pi() * $r * $r;
}


$r = 10;
echo "Luas lingkaran = " . luasLingkaran($r);

