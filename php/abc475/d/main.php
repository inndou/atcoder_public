<?php

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$s_len = strlen($s);

$n = 10 ** $s_len;
$primes = generatePrimes($n);
$hoge = 7;

function generatePrimes(int $n): array {
    $is_primes= array_fill(2, $n - 1, true); // 2から$nまで
    for ($i = 2; $i * $i <= $n; $i++) {
        if ($is_primes[$i] === true) { // 倍数を候補から除外する
            for ($j = $i * $i; $j <= $n; $j += $i) {
                // 2i, 3i, ..., (i-1)i の場合、すでに判断されている
                $is_primes[$j] = false;
            }
        }
    }
    return array_keys(array_filter($is_primes));
}

function sameForm(string $s, int $value):bool {
    if(strlen($s) !== strlen(strval($value))) {
        return false;
    }
    $dists = [];
    for($i = 0; $i < strlen($s); $i++) {
        $s_char = $s[$i];
        $value_char = strval($value)[$i];

        if(isset($dists[$s_char]) === true) {
            if($dists[$s_char] === $value_char) {

            } else {
                return false;
            }
        } else {
            $dists[$s_char] = $value_char;
        }
    }

    return true;
}


