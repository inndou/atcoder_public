<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}



$sum = gmp_init(0);
foreach($as as $a) {
	$sum = gmp_add($sum, $a);
}

$avg = gmp_intval(gmp_div_q($sum, $n));
$ranges = [$avg - 2, $avg - 1, $avg, $avg + 1, $avg + 2];
// 偶数時数
$min = PHP_INT_MAX;
foreach ($ranges as $value) {
	$diff = 0;
	for($i = 0; $i < $n; $i++) {
		if($as[$i] > $value) {
			$diff += $as[$i] - $value - 1;
		} else {
			$diff += $value - $as[$i];
		}
	}
	$min = min($diff, $min);
}

if($min % 2 === 1) {
	$ans = ($min + 1) / 2;
} else {
	$ans = $min / 2;
}

echo $ans . PHP_EOL;
