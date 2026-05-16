<?php

//[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$as = [];
for($i = 0; $i < 6; $i++) {
    $as[] =  array_map('intval', explode(' ', trim(fgets(STDIN))));
}

$dists = array_fill(0, 3, array_fill(0, 6, 0));
for($i = 0; $i < 3; $i++) {
    for($j = 0; $j < 6; $j++) {
        $dists[$i][$as[$i][$j] - 1] ??= 0;
        $dists[$i][$as[$i][$j] - 1]++;
    }
}

$ans = 0;
$ans += $dists[0][3] * $dists[1][4] * $dists[2][5];
$ans += $dists[0][3] * $dists[1][5] * $dists[2][4];
$ans += $dists[0][4] * $dists[1][3] * $dists[2][5];
$ans += $dists[0][4] * $dists[1][5] * $dists[2][3];
$ans += $dists[0][5] * $dists[1][3] * $dists[2][4];
$ans += $dists[0][5] * $dists[1][4] * $dists[2][3];
echo $ans / (6 ** 3) . PHP_EOL;
