<?php

[$n] = fscanf(STDIN, "%d");
$as = explode(' ', trim(fgets(STDIN)));

sort($as); // 並び替えしても問題なし

$cum_sums = array_fill(0, $n, 0);
for($i = 0; $i < $n; $i++) {
	$cum_sums[$i + 1] = $cum_sums[$i] + (int)$as[$i];
}

$ans = 0;
for($i = 0; $i < $n - 1; $i++) {
	// 二分探索
	$ok = 0;
	$ng = $n;
	while($ng - $ok > 1) {
		$mid = intdiv($ok + $ng, 2);
		if($as[$i] + $as[$mid] < 100000000) {
			$ok = $mid;
		} else {
			$ng = $mid;
		}
	}

	if($ok > $i) {
		$ans += $cum_sums[$ok + 1] - $cum_sums[$i + 1] + $as[$i] * ($ok - $i);
	}

	$start = max($ok + 1, $i + 1);
	if($n > $start) {
		$ans += $cum_sums[$n] - $cum_sums[$start] + $as[$i] * ($n - $start)
			- ($n - $start) * 100000000;
	}
}

echo $ans . PHP_EOL;




















































