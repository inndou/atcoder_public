<?php

[$n] = fscanf(STDIN, "%d");


$maps = [];
$sum = 0;
for($i = 0; $i < $n; $i++) {
	[$s, $c] = fscanf(STDIN, "%s %d");
	$maps[$s] = $c;
	$sum += $c;
}

ksort($maps, SORT_STRING);

$count = $sum % $n;

$target  = 0;
foreach ($maps as $key => $value) {
	if($target == $count) {

		echo $key . PHP_EOL;
		exit;
	}
	$target++;
}




