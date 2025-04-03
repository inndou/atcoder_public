<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));

//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$maps = [];
foreach($as as $a) {
	$maps[$a] = ($maps[$a] ?? 0) + 1;
}

ksort($maps);

$sum = -PHP_INT_MAX;
$value_prev2 = 0;
$value_prev = 0;
for($i = 0; $i <= 100000; $i++) {
	$value = $maps[$i] ?? 0;
	$sum = max($sum, $value_prev2 + $value_prev + $value);
	$value_prev2 = $value_prev;
	$value_prev = $value;
}
echo $sum . PHP_EOL;
