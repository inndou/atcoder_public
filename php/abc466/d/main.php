<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$grid_ys = array_fill(0, $n, -1);
$grid_xs = array_fill(0, $n, -1);

for($i = 0; $i < $m; $i++) {
    [$r, $c] = fscanf(STDIN, "%d %d");
    $r--;
    $c--;

    $grid_ys[$r] = $i;
    $grid_xs[$c] = $i;
}

//print_r($grids);

$ans = 0;
for($i = 0; $i < $n; $i++) {
    for($j = 0; $j < $n; $j++) {
        if($grid_ys[$i] === $grid_xs[$j] && $grid_xs[$i] !== -1) {
            $ans++;
        }
    }
}
echo $ans . PHP_EOL;
