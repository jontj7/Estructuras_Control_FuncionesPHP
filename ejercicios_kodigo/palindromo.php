<?php
mb_internal_encoding('UTF-8');

function esPalindromo(string $texto): bool {
    $t = mb_strtolower($texto, 'UTF-8');
    $t = preg_replace('/[^\p{L}\p{N}]/u', '', $t);
    $chars = preg_split('//u', $t, -1, PREG_SPLIT_NO_EMPTY);
    $rev = implode('', array_reverse($chars));
    return $t === $rev;
}

$input = $argv[1] ?? null;                
if ($input === null) {
    fwrite(STDERR, "Uso: php palindromo.php \"texto\"\n");
    exit(1);
}

echo "\"$input\" " . (esPalindromo($input) ? "es palíndromo" : "no es palíndromo") . PHP_EOL;
