<?php
declare(strict_types=1);

function lista_invertida(array $arr): array {
    $resultado = [];
    for ($i = count($arr) - 1; $i >= 0; $i--) {
        $resultado[] = $arr[$i];
    }
    return $resultado;
}

$input = $argv[1] ?? null;
if ($input !== null) {
    $items = array_map('trim', explode(',', $input));
    $arr = array_map(fn($x) => is_numeric($x) ? $x + 0 : $x, $items);
} else {
    $arr = [10, 20, 30, 40, 50];
}

$manual = lista_invertida($arr);
$conFunc = array_reverse($arr);

echo "Entrada: [" . implode(", ", $arr) . "]\n";
echo "Invertido (manual): [" . implode(", ", $manual) . "]\n";
echo "Invertido (array_reverse): [" . implode(", ", $conFunc) . "]\n";
