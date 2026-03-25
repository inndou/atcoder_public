<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $q] = fscanf(STDIN, "%d %d");
$xs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$x_set = [];
$x_set_counts = [];
for($i = 0; $i < $q; $i++) {
    if(isset($x_set[$xs[$i]]) === false) {
        $x_set[$xs[$i]] = true;
    } else {
        unset($x_set[$xs[$i]]);
    }

    $x_set_counts[$i] = count($x_set);
}

$cums = array_fill(0, count($x_set_counts), 0);
for($i = 1; $i <= count($x_set_counts); $i++) {
    $cums[$i] = $cums[$i - 1] + $x_set_counts[$i- 1];
}

$starts = [];
$sums = array_fill(1, $n, 0);
for($i = 0; $i < $q; $i++) {
    $x = $xs[$i];
    if(isset($starts[$x]) === true) {
        $start = $starts[$x];
        unset($starts[$x]);
        $end = $i;
        $sums[$x] ??= 0;
        $sums[$x] += $cums[$end] - $cums[$start];
    } else {
        $starts[$x] = $i;
    }
}

foreach ($starts as $x => $start) {
    $end = $q;
    $sums[$x] ??= 0;
    $sums[$x] += $cums[$end] - $cums[$start];
}

ksort($sums);
echo implode(' ', $sums) . PHP_EOL;


// TODO 2025/0929 主客転倒
// TODO 答えは0の場合も出力する

