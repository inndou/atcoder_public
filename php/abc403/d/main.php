<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $d] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$a_max = max($as);

if($d === 0) {
    $dists = [];
    foreach($as as $a) {
        $dists[$a] ??= 0;
        $dists[$a]++;
    }

    $ans = 0;
    foreach ($dists as $key => $value) {
        if($value > 1) {
            $ans += $value - 1;
        }
    }
    echo $ans . PHP_EOL;
    exit;
}

$dists = array_fill(0, $d, array_fill(0, intdiv(($a_max + $d), $d), 0));
foreach($as as $a) {
    $first = $a % $d;
    $second = intdiv($a, $d);
    $dists[$first][$second]++;
}

$ans = 0;
foreach ($dists as $dist_values) {
    $costs = [0, 0];
    foreach ($dist_values as $key => $value) {
        if($value === 0) {
            // TODO 清算
            if($costs[0] > 0 && $costs[1] > 0) {
                $ans += min($costs[0], $costs[1]);
            }
            $costs = [0, 0];
        } else {
            $costs[$key % 2] += $value;
        }
    }
    // TODO 清算
    if($costs[0] > 0 && $costs[1] > 0) {
        $ans += min($costs[0], $costs[1]);
    }
}
echo $ans . PHP_EOL;
