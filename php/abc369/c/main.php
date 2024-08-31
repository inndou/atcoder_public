<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$as = [];
while ($stdin = trim(fgets(STDIN))) {
	$as = array_map('intval', explode(' ', $stdin));
}


if($n === 1) {
	echo '1' . PHP_EOL;
	exit;
}

$d_cur = 0;
$d_pre = 0;
$length_max_cur = 0;
$length_max_pre = 0;
$ans = 0;
for($i = 1; $i < $n; $i++) {
	$is_same = false;
	$d_cur = $as[$i] - $as[$i - 1];
	if($d_cur === $d_pre) {
		$length_max_cur++;
		$length_max_pre = $length_max_cur;
		$is_same = true;
	} else {
		$length_max_cur = 1;
	}

	if($is_same === false) {
		// 精算する
		if($length_max_pre >= 2) {
			$ans += $length_max_pre * ($length_max_pre - 1) / 2;
			$length_max_pre = $length_max_cur;
		}
	}

	$d_pre = $d_cur;
}

if($is_same === true) {
	if ($length_max_pre >= 2) {
		$ans += $length_max_pre * ($length_max_pre - 1) / 2;
	}
}
$ans += $n;
$ans += ($n - 1);
echo $ans . PHP_EOL;



















































