<?php

declare(strict_types=1);

function frecuencia_caracteres(string $texto, bool $ignorarEspacios = false): array {
    $chars = preg_split('//u', $texto, -1, PREG_SPLIT_NO_EMPTY);
    if ($chars === false) return [];

    $frecuencia = [];
    foreach ($chars as $c) {
        if ($ignorarEspacios && preg_match('/\s/u', $c)) continue;
        $frecuencia[$c] = ($frecuencia[$c] ?? 0) + 1;
    }
    return $frecuencia;
}

$input = $argv[1] ?? null;
$texto = $input !== null ? (string)$input : "Hola mundo 🙂 Hola";

$freqConEspacios = frecuencia_caracteres($texto, false);
$freqSinEspacios = frecuencia_caracteres($texto, true);

echo "Texto: \"$texto\"\n\n";
echo "Frecuencia (incluyendo espacios):\n";
foreach ($freqConEspacios as $char => $count) {
    $visible = $char;
    if ($char === " ") $visible = "[espacio]";
    if ($char === "\n") $visible = "[\\n]";
    if ($char === "\t") $visible = "[\\t]";
    echo "  {$visible} => {$count}\n";
}

echo "\nFrecuencia (ignorando espacios):\n";
foreach ($freqSinEspacios as $char => $count) {
    $visible = $char === " " ? "[espacio]" : $char;
    echo "  {$visible} => {$count}\n";
}
