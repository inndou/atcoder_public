<?php

[$t] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];

while ($stdin = trim(fgets(STDIN))) {
	[$n, $a, $b] = array_map('intval', explode(' ', $stdin));

	$piece_max = PHP_INT_MIN;
	$wh_max = $n - $a;
	$safe_row = 0; // TODO
	if($a === 0) {
		if ($wh_max % 2 === 0) {
			$piece_max = $wh_max * ($wh_max / 2);
		} else {
			$piece_max = $wh_max * (($wh_max - 1) / 2);
		}
	} else if($a > $n) {
		echo 'No' . PHP_EOL;
		continue;
	} else if(2 * $a - 1 <= $n) {
		$safe_row = max(0, $a - 1);
		$safe_cell = max(0,pow($a - 1,  2) - 1);
		if ($wh_max % 2 === 0) {
			$piece_max = $wh_max * ($wh_max / 2);
		} else {
			$piece_max = $wh_max * (($wh_max + 1) / 2);
		}
		$piece_max += $safe_cell;
	} else {
		$safe_row = max(0, $n - $a - 1);
		$safe_cell = max(0, pow($n - $a,  2) - 1);
		$wh_max -= $safe_row;
		if ($wh_max % 2 === 0) {
			$piece_max = $wh_max * ($wh_max / 2);
		} else {
			$piece_max = $wh_max * (($wh_max + 1) / 2);
		}
		$piece_max += $safe_cell;
	}

	if($b > $piece_max) {
		echo 'No' . PHP_EOL;
	} else {
		echo 'Yes' . PHP_EOL;
	}
}

