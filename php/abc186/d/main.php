<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$as = array_map('intval', $as);

$ans = 0;
//for($i = 1; $i < $n; $i++) {
//	for($j = $i + 1; $j <= $n; $j++) {
//
//	}
//}
rsort($as, SORT_NUMERIC);
for($i = 0; $i < $n; $i++) {
	if($i !== $n - 1) {
		$ans += $as[$i] * ($n - $i - 1);
	}
	if($i !== 0) {
		$ans -= $as[$i] * $i;
	}
}

echo $ans . PHP_EOL;