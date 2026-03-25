<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$max = max($as);
$small_prime_factors = generateSmallPrimeFactors($max);
//print_r($small_prime_factors);

$cums = [];
for($i = 0; $i < $n; $i ++) {
    $a = $as[$i];
    $factors = primeFactorizationFromSmallPrimeFactors($a);
    $prime_flattens = [];
    foreach($factors as $prime => $cnt) {
        for($j = 0; $j < $cnt; $j++) {
            $prime_flattens[] = $prime;
        }
    }
    $visiteds = [];
    $dps = [];
    $dps[1] = true;
    $cums[1] ??= 0;
    $cums[1]++;
    for($j = 0; $j < count($prime_flattens); $j++) {
        $prime = $prime_flattens[$j];
        foreach($dps as $value => $_) {
            if(isset($dps[$value * $prime]) === false) {
                $dps[$value * $prime] = true;
                $cums[$value * $prime] ??= 0;
                $cums[$value * $prime]++;
            }
        }
    }
}
//print_r($cums);
//echo $ans . PHP_EOL;
$ans = -1;
foreach($cums as $gcd => $cnt) {
    $ans = max($ans, $cnt * $gcd);
}

echo $ans . PHP_EOL;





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
