<?php

[$t] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$max = 10 ** 6;
$small_prime_factors = generateSmallPrimeFactors($max);

for($i = 0; $i < $t; $i++) {
    [$n] = fscanf(STDIN, "%d");
    $as = array_map('intval', explode(' ', trim(fgets(STDIN))));
    $tmps = [];
    $prime_values = [];
    for($j = 0; $j < $n; $j++) {
        $a = $as[$j];
        $prime_factors = primeFactorizationFromSmallPrimeFactors($a);
        foreach ($prime_factors as $prime => $count) {
            $tmps[$j][$prime] = $count;
            $prime_values[$prime] = true;
        }
    }

    $cum_forward = [];
    for($j = 0; $j < $n; $j++) {
        foreach ($prime_values as $prime => $_) {
            $cum_forward[$j][$prime] ??= 0;
            if($j === 0) {
                $cum_forward[$j][$prime] = $tmps[$j][$prime] ?? 0;
                continue;
            }
            $cum_forward[$j][$prime] = max($cum_forward[$j - 1][$prime], $tmps[$j][$prime] ?? 0);
        }
    }

    $cum_backwords = [];
    for($j = $n - 1; $j >= 0; $j--) {
        foreach ($prime_values as $prime => $_) {
            $cum_backwords[$j][$prime] ??= 0;
            if($j === $n - 1) {
                $cum_backwords[$j][$prime] = $tmps[$j][$prime] ?? 0;
                continue;
            }
            $cum_backwords[$j][$prime] = max($cum_backwords[$j + 1][$prime], $tmps[$j][$prime] ?? 0);
        }
    }

    $anss = [];
    for($j = 0; $j < $n; $j++) {
        $ans = 1;
        foreach ($prime_values as $prime => $_) {
            if($j === 0) {
                $ans *= $cum_backwords[$j + 1][$prime];
            } else if($j === $n - 1) {
                $ans *= $cum_forward[$j - 1][$prime];
            } else {
                $ans *= max($cum_forward[$j - 1][$prime], $cum_backwords[$j + 1][$prime]);
            }
        }
        $anss[] = $ans;
    }
    echo implode(' ', $anss) . PHP_EOL;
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
