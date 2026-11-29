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

$dist_xs = array_fill(0, $n, false);
$dist_ys = array_fill(0, $n, false);

foreach ($grid_xs as $grid_x) {
    $dist_xs[$grid_x] = true;
}
foreach ($grid_ys as $grid_y) {
    $dist_ys[$grid_y] = true;
}


$ans = 0;
foreach ($dist_xs as $x => $bool) {
    if($x === -1) continue;
    if($bool === false) continue;
    if(isset($dist_ys[$x]) === true && $dist_ys[$x] === true & $dist_ys[$x] !== -1) {
        $ans++;
    }
}
echo $ans . PHP_EOL;













