<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $rx] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$a_max = max($as);

if($rx === 0) {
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

$dists = array_fill(0, $rx, array_fill(0, intdiv(($a_max + $rx), $rx), 0));
foreach($as as $a) {
    $first = $a % $rx;
    $second = intdiv($a, $rx);
    $dists[$first][$second]++;
}

$ans = 0;
foreach ($dists as $dist_values) {
    $dps = [];
    foreach ($dist_values as $key => $value) {
        if($value === 0) {
            // TODO 清算
            if($machine_power_costs[0] > 0 && $machine_power_costs[1] > 0) {
                $ans += min($machine_power_costs[0], $machine_power_costs[1]);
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
