<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
while ($stdin = trim(fgets(STDIN))) {
	$query = intval($stdin);

    $x = gmp_intval(gmp_sqrt($stdin));
    // 10 ** 6の数
    for($j = $x; $j >= 1 ; $j--) {
        $factors = primeFactorization($j);
        if(count($factors) == 2) {
            echo $j ** 2 . PHP_EOL;
            break;
        }
    }
}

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