<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$as = [];
$count_1st = 0;
$count_2nd = 0;
for($i = 0; $i < $n * $n; $i++) {
	$stdin = trim(fgets(STDIN));
	$as[$count_1st][$count_2nd] = array_map('intval', explode(' ', $stdin));
	$count_2nd++;
	if($count_2nd === $n) {
		$count_2nd = 0;
		$count_1st++;
	}
}

// 累積和の作成
$dists[0][0][0] = 0;
for($i = 0; $i < $n; $i++) {
	$dists[$i + 1][0][0] = 0;
	for($j = 0; $j < $n; $j++) {
		$dists[$i + 1][$j + 1][0] = 0;
		for($k = 0; $k < $n; $k++) {
			$dists[$i + 1][$j + 1][$k + 1] = $dists[$i + 1][$j + 1][$k] + $as[$i][$j][$k];
		}
	}
}


[$q] = fscanf(STDIN, "%d");

$qs = [];
for($i = 0; $i < $q; $i++) {
	$stdin = trim(fgets(STDIN));
	$qs[] = array_map('intval', explode(' ', $stdin));
}

