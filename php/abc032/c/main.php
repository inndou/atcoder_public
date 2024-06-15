<?php

//[$n] = fscanf(STDIN, "%d %d");
[$n, $k] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ss = [];
while ([$s] = fscanf(STDIN, "%d")) {
	$ss[] = $s;
}

$turn = 'end';
$multiple = 1;
$ans = 0;
$start = 0;
$end = 0;
while ($start < $n && $end < $n) {
	// 終了を進めるとき進めるかどうかを判定
	$start_value = $ss[$start];
	$end_value = $ss[$end];
	if($end_value === 0) {
		$ans = $n;
		break;
	}
	if($multiple * $end_value <= $k) {
		$multiple *= $end_value;
		$ans = max($ans, $end - $start + 1);
		$end++;
	} else {
		$multiple /= $start_value;
		$start++;
	}
}
echo $ans . PHP_EOL;