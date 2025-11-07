<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");

//$w_max = 11; // TODO
$w_max = intdiv(500 * $n , 2); // TODO

//$dps = array_fill(0, $n + 1, []);
$dps = [];
$dps[0] = 0;
$w_sum = 0;
for($i = 1; $i <= $n; $i++) {
    $stdin = trim(fgets(STDIN));
	[$w, $h, $b] = array_map('intval', explode(' ', $stdin));

    $dps_new = $dps;
    foreach ($dps as $j => $value) {
        // 頭に追加
        if(isset($dps[$j + $w]) === true) {
            $dps_new[$j + $w] = max($dps_new[$j + $w], $value + $h);
        } else {
            $dps_new[$j + $w] = $value + $h;
        }
        // 体に追加
        if(isset($dps[$j]) === true) {
            $dps_new[$j] = max($dps_new[$j], $value + $b);
        } else {
            $dps_new[$j] = $value + $b;
        }
    }
    $dps = $dps_new;

    $w_sum += $w;
}

$ans = 0;
for($i = 0; $i <= intdiv($w_sum,  2); $i++) {
//for($i = 0; $i <= $w_sum; $i++) {
//    if($dps[$n][$i] > 0 ) {
//        echo $dps[$n][$i] . PHP_EOL;
//    }
    if(isset($dps[$i]) === false) continue;
    $ans = max($ans, $dps[$i]);
}
echo $ans . PHP_EOL;
