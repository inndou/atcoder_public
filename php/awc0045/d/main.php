<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$queue = new SplPriorityQueue();
$a_max = 0;
for($i = 0; $i < $n; $i++) {
    $a = $as[$i];
    $a_max = max($a, $a_max);
    $queue->insert($a, $a);
}

$small_prime_factors = generateSmallPrimeFactors($a_max);
$large_prime_factors = generateLargePrimeFactors($a_max);
print_r($large_prime_factors);

$ans1 = 0;
while($queue->isEmpty() === false && $queue->top() >= 2) {
    $a = $queue->extract();
    $large_prime_factor = $small_prime_factors[$a];
    $small_prime_factor = intdiv($a, $large_prime_factor);
    for($i = 0; $i < $large_prime_factor; $i++) {
        $queue->insert($small_prime_factor, $small_prime_factor);
    }
    $ans1++;
}

$queue = new SplPriorityQueue();
for ($i = 0; $i < $n; $i++) {
    $a = $as[$i];
    $queue->insert($a, $a);
}
$ans2 = 0;
while($queue->isEmpty() === false && $queue->top() >= 2) {
    $a = $queue->extract();
    $large_prime_factor = $large_prime_factors[$a];
    $small_prime_factor = intdiv($a, $large_prime_factor);
    for($i = 0; $i < $large_prime_factor; $i++) {
        $queue->insert($small_prime_factor, $small_prime_factor);
    }
    $ans2++;
}

echo $ans1, ' ', $ans2, PHP_EOL;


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

function generateLargePrimeFactors(int $n): array {
    $large_prime_factors = range(0, $n, 1);

    for ($i = 2; $i <= $n; $i++) {
        if ($large_prime_factors[$i] === $i) { // 倍数を候補から除外する
            for ($j = $i; $j <= $n; $j += $i) { // 初期値が$i
                $large_prime_factors[$j] = $i; // 上書きOK
            }
        }
    }

    return $large_prime_factors;
}
