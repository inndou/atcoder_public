<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $k] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$dists = [];
foreach ($as as $a) {
    $factors = primeFactorization($a);
    foreach ($factors as $factor => $count) {
        $dists[$factor] ??= 0;
        $dists[$factor] += $count;
    }
}


foreach ($as as $a) {
    $ans = 1;
    $factors = primeFactorization($a);
    $dists_diffs = [];
    foreach ($factors as $factor => $count) {
        $dists_diffs[$factor] ??= 0;
        $dists[$factor] -= $count; // 自分の分を引く
        $dists_diffs[$factor] += $count;
        for($i = 0; $i < $count; $i++) {
            if($dists[$factor] > 0) {
                $dists[$factor]--;
                $dists_diffs[$factor]++;
                $ans *= $factor;
            }
        }
    }
    foreach ($dists_diffs as $factor => $count) {
        $dists[$factor] += $count; // 自分の分を戻す
    }
    echo $ans . PHP_EOL;
}


$hoge = '';


function primeFactorization(int $n): array {
    $factors = [];
    // 素数を求める
    // sqrt($n) まであるので高速 (エラトステネスの篩の場合、2回のsqrt($n))
    $primes = generatePrimes((int)sqrt($n) + 1);

    foreach ($primes as $divisor) {
        while ($n % $divisor == 0) {
            $factors[$divisor] ??= 0;
            $factors[$divisor]++;
            $n /= $divisor;
        }
    }

    if ($n > 1) { // その数自体のみのとき
        $factors[$n] = 1;
    }

    return $factors;
}
function generatePrimes(int $n): array {
    $is_primes= array_fill(2, $n - 1, true); // $nまで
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