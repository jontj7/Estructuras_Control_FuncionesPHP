<?php
// esPrimo(x): true si x es primo, false si no.
// Descarta <=1 y pares >2. Prueba impares hasta √x.
function esPrimo(int $x): bool {
    if ($x <= 1) return false;
    if ($x === 2) return true;
    if ($x % 2 === 0) return false;
    $lim = (int)floor(sqrt($x));
    for ($i = 3; $i <= $lim; $i += 2) {
        if ($x % $i === 0) return false;
    }
    return true;
}


$n = (int)($argv[1] ?? 17);
echo "$n " . (esPrimo($n) ? "es primo" : "no es primo") . PHP_EOL;
