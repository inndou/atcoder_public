<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));


$count = 0;
$pos_pres = [0, 0];
$ans = 0;
while ($stdin = trim(fgets(STDIN))) {
	[$x, $y] = array_map('intval', explode(' ', $stdin));
	$x_pre = $pos_pres[0];
	$y_pre = $pos_pres[1];
	$ans += sqrt(pow($x - $x_pre, 2) + pow($y - $y_pre, 2));
	$pos_pres = [$x, $y];
}

$x_pre = $pos_pres[0];
$y_pre = $pos_pres[1];
$ans += sqrt(pow(0 - $x_pre, 2) + pow(0 - $y_pre, 2));

echo $ans . PHP_EOL;

