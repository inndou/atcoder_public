<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$xys = [];
while ($stdin = trim(fgets(STDIN))) {
	$xys[] = array_map('intval', explode(' ', $stdin));
}


$anss = [];
for($i = 0; $i < $n; $i++) {
    [$x_from, $y_from] = $xys[$i];
    for($j = 0; $j < $n; $j++) {
        if($i === $j) continue;
        [$x_to, $y_to] = $xys[$j];
        $x_dist = $x_to - $x_from;
        $y_dist = $y_to - $y_from;

        if($x_dist === 0) {
            if($y_dist > 0) {
                $y_dist = 1;
            } else {
                $y_dist = -1;
            }
        } else if($y_dist === 0) {
            if($x_dist > 0) {
                $x_dist = 1;
            } else {
                $x_dist = -1;
            }
        } else {
            $gcd = gmp_intval(gmp_gcd($x_dist, $y_dist));
            $x_dist = intdiv($x_dist, $gcd);
            $y_dist = intdiv($y_dist, $gcd);
        }

        $anss["{$x_dist}:{$y_dist}"] = true;
    }
}

echo count($anss) . PHP_EOL;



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

    if ($n > 1) { // $n は残りの素数
        $factors[$n] = 1;
    }

    return $factors;
}

function generatePrimes(int $n): array {
    $is_primes= array_fill(2, $n - 1, true);
    for ($i = 2; $i * $i <= $n; $i++) {
        if ($is_primes[$i]) { // 倍数を候補から除外する
            for ($j = $i * $i; $j <= $n; $j += $i) {
                $is_primes[$j] = false;
            }
        }
    }
    return array_keys(array_filter($is_primes));
}
