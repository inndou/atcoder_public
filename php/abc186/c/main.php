<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ans = 0;

for($i = 1; $i <= $n; $i++) {
	$n_10 = $i;
	$n_10_count = substr_count($i, 7);

	$tmp = $i;
	$n8 = '';
	while ($tmp > 0) {
		$n8 = $tmp % 8 . $n8;
		$tmp = intdiv($tmp, 8);
	}
//	$n8 = decoct($i);
	$n_8_count = substr_count($n8, 7);

	if ($n_10_count == 0 && $n_8_count == 0) {
		$ans++;
	}
}

echo $ans . PHP_EOL;
