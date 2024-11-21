<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
[$q] = fscanf(STDIN, "%d");



$scales = [];
for($i = 0; $i < $n; $i++) {
	if($i % 2 === 0) {
		if($as[$i] === 0) {
			continue;
		}
		if(isset($as[$i - 1]) === false) {
			$scales[] = [PHP_INT_MIN, $as[$i]];
		} else if(isset($as[$i]) === false) {
			$scales[] = [$as[$i - 1], PHP_INT_MAX];
		} else {
			$scales[] = [$as[$i - 1], $as[$i]];
		}
	}
}

// 下駄をはく
$scales[count($scales)] = [$as[$i - 1] + 100, PHP_INT_MAX];
$scales[-1] = [PHP_INT_MIN, 0];



$cums[0] = 0;
for($i = 1; $i <= $n / 2; $i++) {
	$cums[$i] = $cums[$i - 1] + $scales[$i - 1][1] - $scales[$i - 1][0];
}


//var_dump($scales);
//var_dump($cums);



$lrs = [];
while ($stdin = trim(fgets(STDIN))) {
	$lrs[] = explode(' ', $stdin);
}

for($i = 0; $i < $q; $i++) {
	[$l, $r] = $lrs[$i];

	// $lからみた最近の睡眠開始時刻の二分探索
	$ok = -1;
	$ng = $q;
	while ($ng - $ok > 1) {
		$mid = intdiv($ng + $ok, 2);
		if($scales[$mid][0] <= $l){
			$ok = $mid;
		} else {
			$ng = $mid;
		}
	}

	[$l_sleep_start, $l_sleep_end] = $scales[$ok];
	$l_index = $ok;

	// $rからみた最近の睡眠開始時刻の二分探索
	$ok = -1;
	$ng = count($scales);
	while ($ng - $ok > 1) {
		$mid = intdiv($ng + $ok, 2);
		if($scales[$mid][0] <= $r){
			$ok = $mid;
		} else {
			$ng = $mid;
		}
	}

	[$r_sleep_start, $r_sleep_end] = $scales[$ok];
	$r_index = $ok;


	// 同じブロックのとき // TODO
	$ans = 0;
	if($l <= $l_sleep_end) { // 先頭の△
		$ans += $l_sleep_end - $l;
	}

	$ans += $cums[$r_index] - $cums[$l_index + 1];

	if($r <= $r_sleep_end) { // 後尾の△
		$ans += $r - $r_sleep_start;
	} else {
		$ans += $r_sleep_end - $r_sleep_start;
	}

	echo $ans . PHP_EOL;
}

























