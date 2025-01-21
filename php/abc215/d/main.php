<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$primes = generatePrimes($m);
$prime_true_dists = [];
foreach ($primes as $prime) {
    $prime_true_dists[$prime] = true;
}
foreach($primes as $prime) {
    for($j = 0; $j < $n; $j++){
        if($as[$j] % $prime === 0) {
            $prime_true_dists[$prime] = false;
            break;
        }
    }
}

$anss = [];
foreach ($prime_true_dists as $prime => $bool) {
    if($bool === true) {
        for($i = $prime; $i <= $m; $i += $prime) {
            $anss[$i] = true;
        }
    }
}

echo count($anss) + 1 . PHP_EOL;
echo '1' . PHP_EOL;
echo implode(PHP_EOL, array_keys($anss)) . PHP_EOL;

function primeFactorization($n) {
    $factors = [];
    $primes = generatePrimes($n);
    foreach($primes as $prime) {
        while ($n % $prime === 0) {
            $factors[$prime] ??= 0;
            $factors[$prime] ++;
            $n  = intdiv($n, $prime);
        }
    }
    return $factors;
}

function generatePrimes(int $n): array {
    $is_primes = array_fill(2, $n - 1, true);
    for($i = 2; $i * $i <= $n; $i++) {
        if($is_primes[$i] === true) {
            if($n % $i === 0) {
                for($j = $i * $i; $j <= $n; $j += $i) {
                    $is_primes[$j] = false;
                }
            }
        }
    }

    return array_keys(array_filter($is_primes, function ($x) {return $x;}));
}

