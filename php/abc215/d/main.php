<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $n] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$is_one = true;
for($i = 0; $i < $n; $i++) {
    if($as[$i] !== 1) {
        $is_one = false;
    }
}
if($is_one === true) {
    echo $n . PHP_EOL;
    for($i = 1; $i <= $n; $i++) {
        echo $i . PHP_EOL;
    }
    exit;
}



$divisor_set = [];
foreach($as as $a) {
    for ($i = 1; $i * $i <= $a; $i++) {
        if ($a % $i == 0) {
            $divisor_set[$i] = true;
            $divisor_set[intdiv($a, $i)] = true;
        }
    }
}

// 素数のみに絞る
$primes = generatePrimes($n);
foreach($primes as $prime) {
    if(isset($divisor_set[$prime]) === true) {
        $divisor_set[$prime] = false;
    }
}
$divisor_set = array_filter($divisor_set, function($value) {return $value === false;});

$anss = [];
for($i = 1; $i <= $n; $i++) {
    $is_ok = true;
    foreach ($divisor_set as $key => $value) {
        if($i % $key === 0) {
            $is_ok = false;
            break;
        }
    }
    if($is_ok === true) {
        $anss[] = $i;
    }
}
echo count($anss) . PHP_EOL;
echo implode(PHP_EOL, $anss). PHP_EOL;



function generatePrimes(int $n) {
    $is_primes = array_fill(2, $n, true);
    for($i = 2; $i * $i <= $n; $i++) {
        if($is_primes[$i] === true) {
            for($j = $i * $i; $j <= $n; $j += $i) {
                $is_primes[$j] = false;
            }
        }
    }
    return array_keys(array_filter($is_primes, function($value) {return $value === true;}));
}









