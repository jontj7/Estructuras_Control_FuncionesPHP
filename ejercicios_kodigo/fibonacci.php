<?php
// generarFibonacci(n): retorna los primeros n términos de la serie.
function generarFibonacci(int $n): array {
    if ($n <= 0) return [];
    if ($n === 1) return [0];
    $serie = [0, 1];
    for ($i = 2; $i < $n; $i++) {
        $serie[] = $serie[$i - 1] + $serie[$i - 2];
    }
    return $serie;
}


$n = $argv[1] ?? 10;                
$val = (int)$n;
echo "Fibonacci($val): " . implode(', ', generarFibonacci($val)) . PHP_EOL;
