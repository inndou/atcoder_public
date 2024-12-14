<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $s] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$i_max = $n * 2; // $n の2倍まで探索

$dists = [];
$sum = 0;
for($i = 0; $i < $i_max; $i++) {
    if($i >= $n) {
        $dists[] = $sum;
        $sum -= $as[$i - $n];
        $sum += $as[$i % $n];
    } else {
        $sum += $as[$i % $n];
    }
}

$as_sum = array_sum($as);

$as_length = count($as);
$j = 0;
$sum = 0;
for($i = 0; $i < $i_max; $i++) {
    if($i !== 0) {
        $sum -= $as[($i - 1) % $as_length];
    }

    while ($i_max > $j && $sum < $s % $as_sum) {
        $sum += $as[$j % $as_length];
        $j++;
    }

    if($j < $i) {
        $j++;
    }

    if($sum === $s % $as_sum) {
        echo 'Yes' . PHP_EOL;
        exit;
    }
}
echo 'No' . PHP_EOL;
