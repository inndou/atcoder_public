<?php

[$n] = fscanf(STDIN, "%d");
//[$w, $b] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$grids = array_fill(0, $n, array_fill(0, $n, -1));
$y = 0;
$x = intdiv($n - 1, 2);
$k = 1;
$grids[$y][$x] = $k;
for($i = 0; $i < $n ** 2 - 1; $i++) {
    $k++;
    if($grids[($y - 1 + $n) % $n][($x + 1) % $n] === -1) {
        $y = ($y - 1 + $n) % $n;
        $x = ($x + 1) % $n;
    } else {
        $y = ($y + 1) % $n;
    }
    $grids[$y][$x] = $k;
}

for($i = 0; $i < $n; $i++){
    echo implode(' ', $grids[$i]) . PHP_EOL;
}




