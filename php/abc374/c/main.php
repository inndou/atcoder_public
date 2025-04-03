<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$ks = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$sum_total = array_sum($ks);

// ビット全探索
$sum_total_min = PHP_INT_MAX;
for($i = 0; $i < 1 << $n; $i++) {
	$bin = str_pad(decbin($i), $n, '0', STR_PAD_LEFT);
	$bins = str_split($bin);
	$sum = 0;
	for($j = 0; $j < $n; $j++) {
		if ($bins[$j] == 1) {
			$sum += $ks[$j];
		}
	}

	$sum_total_min = min($sum_total_min, max($sum, $sum_total - $sum));
}

echo $sum_total_min . PHP_EOL;

