<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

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
	$isPrimes = array_fill(2, $n - 1, true);
	for ($i = 2; $i * $i <= $n; $i++) {
		if ($isPrimes[$i]) { // 倍数を候補から除外する
			for ($j = $i * $i; $j <= $n; $j += $i) {
				$isPrimes[$j] = false;
			}
		}
	}
	return array_keys(array_filter($isPrimes));
}

$maps = [];
foreach ($as as $a) {
	$results = primeFactorization($a);
	foreach ($results as $key => $value) {
		$maps[$key] ??= 0;
		$maps[$key]++;
	}
}

var_dump($maps);