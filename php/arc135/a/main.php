<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$dp[1] = 1;
$dp[2] = 2;
$dp[3] = 3;
$dp[4] = 4;

$mod = 998244353;


if(isset($dp[$n]) === true) {
	echo $dp[$n] . PHP_EOL;
} else {
	echo search($n) . PHP_EOL;
}

function search($x) {
	global $mod, $dps;

	$upper = intdiv(($x + 1), 2);
	$lower = intdiv($x, 2);

	$value = 1;
	if(isset($dps[$upper]) === true) {
		$value *= $dps[$upper] % $mod;
	} else {
		$value *= search($upper) % $mod;
	}

	if(isset($dps[$lower]) === true) {
		$value *= $dps[$lower] % $mod;
	} else {
		$value *= search($lower) % $mod;
	}

	$dps[$x] = $value % $mod;

	return $value % $mod;
}




