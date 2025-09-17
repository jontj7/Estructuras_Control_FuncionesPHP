<?php

declare(strict_types=1);

function suma_pares(array $arr): int {
    $suma = 0;
    foreach ($arr as $valor) {
        if (is_numeric($valor)) {
            $n = (int)$valor;
            if ($n % 2 === 0) {
                $suma += $n;
            }
        }
    }
    return $suma;
}

$input = $argv[1] ?? null;
if ($input !== null) {
    $items = array_map('trim', explode(',', $input));
    $arr = array_map(fn($x) => is_numeric($x) ? (int)$x : $x, $items);
} else {
    $arr = [1, 2, 3, 4, 5, 6, 12, 15];
}

$total = suma_pares($arr);

echo "Arreglo: [" . implode(", ", $arr) . "]\n";
echo "Suma de pares: $total\n";
