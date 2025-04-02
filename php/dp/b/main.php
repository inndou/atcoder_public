<?php

[$n, $k] = fscanf(STDIN, "%d %d");
$hs = explode(' ', trim(fgets(STDIN)));

$costs = array_fill(0, $n, PHP_INT_MAX);
$costs[0] = 0;

for($i = 1; $i < $n; $i++) {
//	if($i = 1) {
//		$costs[$i] = $costs[$i - 1] + abs($hs[$i] - $hs[$i - 1]);
//	}
//	if($i = 2) {
//		$costs[$i] = min(
//			$costs[$i - 1] + abs($hs[$i] - $hs[$i - 1]),
//			$costs[$i - 2] + abs($hs[$i] - $hs[$i - 2])
//		);
//	}
//	if($i = 3) {
//		$costs[$i] = min(
//			$costs[$i - 1] + abs($hs[$i] - $hs[$i - 1]),
//			$costs[$i - 2] + abs($hs[$i] - $hs[$i - 2]),
//			$costs[$i - 3] + abs($hs[$i] - $hs[$i - 3])
//		);
//	}

	$k_max = min($i, $k);
	$targets = [];
	for($j = 1; $j <= $k_max; $j++) {
		$targets[] = $costs[$i - $j] + abs($hs[$i] - $hs[$i - $j]);
	}
	$costs[$i] = min($targets);
}

echo $costs[$n - 1] . PHP_EOL;