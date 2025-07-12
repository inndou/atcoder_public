<?php

// TODO 7/9 success

[$n] = fscanf(STDIN, "%d");
[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
$cs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$c_0starts = array_fill(0, $n, 0);
$c_1starts = array_fill(0, $n, 0);
for($i = 0; $i < $n; $i++) {
    if($i % 2 == 0) { // 偶数回目
        if($s[$i] === '0') {
            $c_1starts[$i] = $cs[$i];
        } else {
            $c_0starts[$i] = $cs[$i];
        }
    } else {
        if($s[$i] === '0') {
            $c_0starts[$i] = $cs[$i];
        } else {
            $c_1starts[$i] = $cs[$i];
        }
    }
}

$l_0start_costs = array_fill(0, $n + 1, 0);
for($i = 1; $i < $n + 1; $i++) {
    $l_0start_costs[$i] = $l_0start_costs[$i - 1] + $c_0starts[$i - 1];
}
$l_1start_costs = array_fill(0, $n + 1, 0);
for($i = 1; $i < $n + 1; $i++) {
    $l_1start_costs[$i] = $l_1start_costs[$i - 1] + $c_1starts[$i - 1];
}
$r_0start_costs = array_fill(0, $n + 1, 0);
for($i = $n - 1; $i >= 0; $i--) {
    $r_0start_costs[$i] = $r_0start_costs[$i + 1] + $c_0starts[$i];
}
$r_1start_costs = array_fill(0, $n + 1, 0);
for($i = $n - 1; $i >= 0; $i--) {
    $r_1start_costs[$i] = $r_1start_costs[$i + 1] + $c_1starts[$i];
}

$ans = PHP_INT_MAX;
for($i = 1; $i < $n; $i++) {
    $ans = min($ans, $l_0start_costs[$i] + $r_1start_costs[$i]);
    $ans = min($ans, $l_1start_costs[$i] + $r_0start_costs[$i]);
}
echo $ans . PHP_EOL;






















