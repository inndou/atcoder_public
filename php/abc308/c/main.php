<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];

$maps = [];
$count = 1;
while ($stdin = trim(fgets(STDIN))) {
	[$a, $b] = array_map('intval', explode(' ', $stdin));
	$maps[$count] = [$a, $b];
	$count++;
}

uasort($maps, function($x, $y) {
	[$a1, $b1] = $x;
	[$a2, $b2] = $y;
	return ($a2 * ($a1 + $b1)) - ($a1 * ($a2 + $b2));
});

$array_keys = array_keys($maps);
echo implode(' ', $array_keys) . PHP_EOL;
