<?php

[$n] = fscanf(STDIN, "%d");
$hs = explode(' ', trim(fgets(STDIN)));

$costs = array_fill(0, $n, PHP_INT_MAX);
$costs[0] = 0;

for($i = 1; $i < $n; $i++) {
	// 1つ
	if($i === 1) {
		$costs[$i] = $costs[$i - 1] + abs($hs[$i] - $hs[$i - 1]);
	} else {
		$costs[$i] = min(
			$costs[$i - 1] + abs($hs[$i] - $hs[$i - 1]),
			$costs[$i - 2] + abs($hs[$i] - $hs[$i - 2])
		);
	}
}

echo $costs[$n - 1] . PHP_EOL;











//$costs[0] = 0;
//for($i = 1; $i < $n; $i++) {
//	$costs[$i] = PHP_INT_MAX;
//	$costs[$i] = min($costs[$i], $costs[$i - 1] + abs($hs[$i] - $hs[$i - 1]));
//	if($i > 1) {
//		$costs[$i] = min($costs[$i], $costs[$i - 2] + abs($hs[$i] - $hs[$i - 2]));
//	}
//}
//
//echo $costs[$n - 1] . PHP_EOL;