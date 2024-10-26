<?php

//[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$maps = [];
while ($stdin = trim(fgets(STDIN))) {
	$maps[] = str_split($stdin);
}
$ys = array_fill(0, 8, true);
$xs = array_fill(0, 8, true);

foreach ($maps as $y => $map_values) {
	foreach ($map_values as $x => $map_value) {
		if($map_value == "#") {
			$ys[$y] = false;
			$xs[$x] = false;
		}
	}
}

$y_length = 0;
foreach ($ys as $y => $y_value) {
	if($y_value === true) {
		$y_length++;
	}
}

$x_length = 0;
foreach ($xs as $x => $x_value) {
	if ($x_value === true) {
		$x_length++;
	}
}
echo $y_length * $x_length . PHP_EOL;


