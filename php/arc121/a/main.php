<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$xs = [];
$ys = [];
$count = 0;
while ($stdin = trim(fgets(STDIN))) {
	[$x, $y] = array_map('intval', explode(' ', $stdin));
	$xs[$count] = $x;
	$ys[$count] = $y;
	$count++;
}

asort($xs, SORT_NUMERIC);
asort($ys, SORT_NUMERIC);

$dists = [];
$x_max_index = array_key_last($xs);
$x_min_index = array_key_first($xs);
$x_max = $xs[$x_max_index];
$x_min = $xs[$x_min_index];
foreach ($xs as $key => $x) {
	$indexes = [$x_min_index, $key];
	sort($indexes);
	$index = implode(':', $indexes);
	$dists[$index] = abs($x - $x_min);
	$indexes = [$x_max_index, $key];
	sort($indexes);
	$index = implode(':', $indexes);
	$dists[$index] = abs($x - $x_max);
}

$y_max_index = array_key_last($ys);
$y_min_index = array_key_first($ys);
$y_max = $ys[$y_max_index];
$y_min = $ys[$y_min_index];
foreach ($ys as $key => $y) {
	$indexes = [$y_min_index, $key];
	sort($indexes);
	$index = implode(':', $indexes);
	if(isset($dists[$index])) {
		$dists[$index] = max($dists[$index], abs($y - $y_min));
	} else {
		$dists[$index] = abs($y - $y_min);
	}
	$indexes = [$y_max_index, $key];
	sort($indexes);
	$index = implode(':', $indexes);
	if(isset($dists[$index])) {
		$dists[$index] = max($dists[$index], abs($y - $y_max));
	} else {
		$dists[$index] =abs($y - $y_max);
	}
}




arsort($dists);

$count = 0;
foreach ($dists as $dist) {
	if($count >= 1) {
		echo $dist . PHP_EOL;
		break;
	}
	$count++;
}







































