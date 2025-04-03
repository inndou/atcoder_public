<?php

[$n, $s, $m, $l] = fscanf(STDIN, "%d %d %d %d");


$min = PHP_INT_MAX;
function tmp($egg_number, $price) {
	// 再起完了条件
	global $point_tmp;
	if($egg_number >= $point_tmp) {
		global $dist_min;
		$dist_min = min($dist_min, $price);
		return;
	}

	global $score_prev;
	tmp($egg_number + 6, $price + $score_prev);

	global $m;
	tmp($egg_number + 8, $price + $m);

	global $l;
	tmp($egg_number + 12, $price + $l);
}

tmp(0, 0);
echo $min . PHP_EOL;


