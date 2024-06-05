<?php

[$n, $a, $b] = fscanf(STDIN, '%d %d %d');

$ans = 0;
for($i = 1; $i <= $n; $i++) {
	$digits = str_split($i);
	$digit_sum = array_sum($digits);
	if($a <= $digit_sum && $digit_sum <= $b) {
		$ans += $i;
	}
}

echo $ans . PHP_EOL;

