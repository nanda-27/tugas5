<?php
function volumeBalok(float $p, float $l, float $t): float {
    return $p * $l * $t;
}

// Meminta input dari user
$p = (float) readline("Masukkan panjang balok: ");
$l = (float) readline("Masukkan lebar balok: ");
$t = (float) readline("Masukkan tinggi balok: ");

echo "Volume balok = " . volumeBalok($p, $l, $t) . PHP_EOL;
