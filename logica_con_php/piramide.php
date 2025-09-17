<?php
declare(strict_types=1);

function imprimir_piramide(int $h): void {
    if ($h < 1) {
        echo "La altura debe ser un entero >= 1\n";
        return;
    }

    for ($fila = 1; $fila <= $h; $fila++) {
        $espacios = $h - $fila;
        for ($i = 0; $i < $espacios; $i++) echo " ";
        $asteriscos = 2 * $fila - 1;
        for ($j = 0; $j < $asteriscos; $j++) echo "*";
        echo PHP_EOL;
    }
}

$argAltura = $argv[1] ?? null;
$h = $argAltura !== null ? (int)$argAltura : 5;

echo "Pirámide de altura {$h}:\n";
imprimir_piramide($h);
