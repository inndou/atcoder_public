<?php
/**
 * Created by IntelliJ IDEA.
 * User: naniw
 * Date: 2026/01/2026/01/03
 * Time: 11:10
 */

function primeFactorizationFromSmallPrimeFactors(int $n): array {
    global $small_prime_factors;

    $factors = [];
    while ($n > 1) {
        $factor = $small_prime_factors[$n];
        $n = intdiv($n, $factor);
        $factors[$factor] ??= 0;
        $factors[$factor]++;
    }
    return $factors;
}

function generateSmallPrimeFactors(int $n): array {
    $small_prime_factors = range(0, $n, 1); // 2から$nまで
    for ($i = 2; $i * $i <= $n; $i++) {
        if ($small_prime_factors[$i] === $i) { // 倍数を候補から除外する
            for ($j = $i * $i; $j <= $n; $j += $i) {
                // 2i, 3i, ..., (i-1)i の場合、すでに判断されている
                if($small_prime_factors[$j] === $j) {
                    $small_prime_factors[$j] = $i;
                }
            }
        }
    }
    return $small_prime_factors;
}

$small_prime_factors = generateSmallPrimeFactors(10);
print_r($small_prime_factors);
print_r(primeFactorizationFromSmallPrimeFactors(10));