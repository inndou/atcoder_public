<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];

$black_xy_maxs = array_fill(0, $n, -1);
$white_xy_mins = array_fill(0, $n, $n);
while ($stdin = trim(fgets(STDIN))) {
	[$x, $y, $c] = explode(' ', $stdin);

    if($c === 'B') {
        $black_xy_maxs[$x - 1] = max($y - 1, $black_xy_maxs[$x - 1]);
    } else {
        $white_xy_mins[$x - 1] = min($y - 1, $white_xy_mins[$x - 1]);
    }
}



$scale = -1;
for($x = $n - 1; $x >= 0; $x--) {
    $black_y_max = $black_xy_maxs[$x];
    $white_y_min = $white_xy_mins[$x];

    if($black_y_max > $white_y_min || $white_y_min <= $scale) {
        echo 'No' . PHP_EOL;
        exit();
    }
    $scale = max($scale, $black_y_max);
}

echo 'Yes' . PHP_EOL;