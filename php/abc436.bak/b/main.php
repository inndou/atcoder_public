<?php

[$n] = fscanf(STDIN, "%d");
//[$w, $b] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$grids = array_fill(0, $n, array_fill(0, $n, -1));
$grids[0][intdiv($n - 1, 2)] = 1;
$r = 0;
$c = intdiv($n - 1, 2);
$k = 1;
for($i = 0; $i < $n ** 2 - 1; $i++) {
    if ($grids[($r - 1 + $n) % $n][($c + 1) % $n] === -1) {
        $grids[($r - 1 + $n) % $n][($c + 1) % $n] = $k + 1;
        $r = ($r - 1 + $n) % $n;
        $c = ($c + 1) % $n;
    } else {
        $grids[($r + 1) % $n][$c] = $k + 1;
        $r = ($r + 1) % $n;
        $c = $c % $n;
    }
    $k ++;
}
for($i = 0; $i < $n; $i++) {
    echo implode(' ', $grids[$i]) . PHP_EOL;
}



//$grids = array_fill(0, $n, array_fill(0, $n, -1));
//$y = 0;
//$x = intdiv($n - 1, 2);
//$k = 1;
//$grids[$y][$x] = $k;
//for($i = 0; $i < $n ** 2 - 1; $i++) {
//    $k++;
//    if($grids[($y - 1 + $n) % $n][($x + 1) % $n] === -1) {
//        $y = ($y - 1 + $n) % $n;
//        $x = ($x + 1) % $n;
//    } else {
//        $y = ($y + 1) % $n;
//    }
//    $grids[$y][$x] = $k;
//}
//
//for($i = 0; $i < $n; $i++){
//    echo implode(' ', $grids[$i]) . PHP_EOL;
//}
//

// TODO 20251228 速度が遅い


