<?php

[$t] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];

while ($stdin = trim(fgets(STDIN))) {
	$t = intval($stdin);

	$pqs = primeFactorization($t);
	arsort($pqs);
	var_dump(array_keys($pqs));
}


function primeFactorization($n) {
	$factors = [];
	$primes = generatePrime($n);

	foreach($primes as $prime) {
		while($n % $prime === 0) {
			$factors[$prime] ??= 0;
			$factors[$prime]++;
			$n /= $prime;
		}
	}

	return $factors;
}

function generatePrime($n) {
	// エラトステネス
	$is_primes = array_fill(2, $n - 1, true);
	for($i = 2; $i * $i < $n; $i++) {
		if($is_primes[$i] === true) {
			for ($j = $i * $i; $j < $n; $j += $i) {
				$is_primes[$j] = false;
			}
		}
	}
	return array_keys(array_filter($is_primes));
}


