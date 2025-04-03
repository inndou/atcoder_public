<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $x] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];

$sum_min = 0;
$stage = 0;
$ans = PHP_INT_MAX;
while ($stdin = trim(fgets(STDIN))) {
	[$a, $b] = array_map('intval', explode(' ', $stdin));

	if($x - $stage < 0) {
		break;
	}

	// ここでクリア
		$ans = min($ans, $sum_min + $a + ($x - $stage) * $b);

	// 次回に持ち越し
	$sum_min += $a + $b;
	$stage++;
}

echo $ans . PHP_EOL;