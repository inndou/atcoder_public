<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$xys = [];
$x_max = PHP_INT_MIN;
$x_min = PHP_INT_MAX;
$y_max = PHP_INT_MIN;
$y_min = PHP_INT_MAX;
//$y_sum = 0;
while ($stdin = trim(fgets(STDIN))) {
	[$x, $y] = array_map('intval', explode(' ', $stdin));
    $xys[] = [$x, $y];
//    $x_sum += $x;
//    $y_sum += $y;
    $x_max = max($x_max, $x);
    $x_min = min($x_min, $x);
    $y_max = max($y_max, $y);
    $y_min = min($y_min, $y);
}

//$x_avg = $x_sum / $n;
//$x_min = intdiv($x_sum, $n);
$x_center = intdiv($x_max + $x_min, 2);
//$x_max = $x_min + 1;
//$y_avg = $y_sum / $n;
//$y_min = intdiv($y_sum, $n);
//$y_max = $y_min + 1;
$y_center = intdiv($y_max + $y_min, 2);

$ans = PHP_INT_MAX;
for($i = $x_center - 3; $i <= $x_center + 3; $i++) {
    for($j = $y_center - 3; $j <= $y_center + 3; $j++) {
        $ans = min($ans, calcPosCnt($i, $j));
    }
}
echo $ans . PHP_EOL;

function calc($x_center, $y_center) {
    global $xys;
    $dist_max = PHP_INT_MIN;
    for($i = 0; $i < count($xys); $i++) {
        [$x, $y] = $xys[$i];
        $dist_max = max($dist_max, max(abs($x - $x_center), abs($y - $y_center)));
    }

    return $dist_max;
}


