<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$grid_num = 2000; // TODO

$udlrs = [];
for($i = 0; $i < $n; $i++) {
    [$u, $d, $l, $r] = fscanf(STDIN, "%d %d %d %d");
    $u--; $d--; $l--; $r--;
    $udlrs[] = [$u, $d, $l, $r];
}

// imos
$imos_forwards = array_fill(-1, $grid_num + 2, array_fill(0, $grid_num + 2, 0));
//$imos_backwords = array_fill(-1, $grid_num + 2, array_fill(0, $grid_num + 1, 0));
for($i = 0; $i < $n; $i++) {
    [$u, $d, $l, $r] = $udlrs[$i];
    // forward
    $imos_forwards[$u][$l]++;
    $imos_forwards[$u][$r + 1]--;
    $imos_forwards[$d + 1][$l]--;
    $imos_forwards[$d + 1][$r + 1]++;
//    // backword
//    $imos_backwords[$d][$r]++;
//    $imos_backwords[$u - 1][$l - 1]--;
}

// cums
$cum_forwards = array_fill(-1, $grid_num + 2, array_fill(-1, $grid_num + 2, 0));
for($y = 0; $y <= $grid_num; $y++) {
    for($x = 0; $x <= $grid_num; $x++) {
        $cum_forwards[$y][$x] = $cum_forwards[$y][$x - 1] + $cum_forwards[$y - 1][$x] - $cum_forwards[$y - 1][$x - 1] + $imos_forwards[$y][$x];
    }
}

$cum_1s = array_fill(-1, $grid_num + 2, array_fill(-1, $grid_num + 2, 0));
$all_covered = 0;
for($y = 0; $y <= $grid_num; $y++) {
    for ($x = 0; $x <= $grid_num; $x++) {
        $value_1 = 0;
        if($cum_forwards[$y][$x] === 1) {
            $value_1 = 1;
        }
        if($cum_forwards[$y][$x] >= 1) {
            $all_covered++;
        }
        $cum_1s[$y][$x] = $cum_1s[$y][$x - 1] + $cum_1s[$y - 1][$x] - $cum_1s[$y - 1][$x - 1] + $value_1;
    }
}


for($i = 0; $i < $n; $i++) {
    [$u, $d, $l, $r] = $udlrs[$i];
    $cum_1 = $cum_1s[$d][$r] - $cum_1s[$d][$l - 1] - $cum_1s[$u - 1][$r] + $cum_1s[$u - 1][$l - 1];
//    echo $cum_1 . PHP_EOL;
    echo 4000000 - $all_covered + $cum_1 . PHP_EOL;
}



