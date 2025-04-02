<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$hs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$h_maxs = [];
$h_maxs[0] = 0;
for($i = 1; $i < $n; $i++) {
	$h_maxs[$i] = max($h_maxs[$i - 1], $hs[$i]);
}

$dists = [];
$dists[0] = 0;
for($i = 1; $i < $n; $i++) {
	if($hs[$i] > $hs[$i - 1]) {
		$alpha = 1;
	} else {
		$alpha = 0;
	}

	$dists[$i] = $dists[$i - 1] + $alpha;
}

$ans = [];
for($i = 1; $i < $n; $i++) {
	$ans[] = $dists[$n - 1] - $dists[$i] + 1;
}
$ans[] = 0;

echo implode(' ', $ans) . PHP_EOL;
