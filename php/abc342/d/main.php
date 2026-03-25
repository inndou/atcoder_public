<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

// エラトステネスの篩の改変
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


$max = max($as);
$small_prime_factors = generateSmallPrimeFactors($max);

$dists = [];
$keys = [];
for($i = 0; $i < $n; $i++) {
    $factors = primeFactorizationFromSmallPrimeFactors($as[$i]);

    ksort($factors);
    $key = '';
    forEach($factors as $factor => $cnt) {
        if($cnt % 2 === 1) {
            if($key === '') {
                $key .= $factor;
            } else {
                $key .= ':' . $factor;
            }
        }
    }

    if($as[$i] === 0) $key = '0';  // 0
    if($as[$i] === 1) $key = ''; // 1
    $dists[$key] ??= 0;
    $dists[$key]++;
    $keys[$i] = $key;
}

$ans = 0;
$not_zero_cnt = 0; // 0
// 1 ''
// 平方 ''
for($i = 0; $i < $n; $i++) {
    $key = $keys[$i];

    if($as[$i] === 0) {
        $ans += $n - $i - 1;
        $ans += $not_zero_cnt;
        continue;
    }

    if(isset($dists[$key]) && $dists[$key] > 0) {
        $dists[$key]--;
        $ans += $dists[$key];
        $not_zero_cnt++;
    }
}

echo $ans . PHP_EOL;



// TODO 20250918 最小素因数テーブル・0・1の特殊処理
// TODO 20260103 python 0の場合、ans += cnt * (n - cnt) + cnt * (cnt - 1) // 2


