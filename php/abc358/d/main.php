<?php

//[$n] = fscanf(STDIN, "%d %d");
[$n, $m] = fscanf(STDIN, "%d %d");
$as = explode(' ', trim(fgets(STDIN)));
$bs = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

sort($as, SORT_NUMERIC);
sort($bs, SORT_NUMERIC);

// 二分探索
$ans = 0;
$ng_start = -1;
for($i = 0; $i < $m; $i++) {
	$target = $bs[$i];

	$ng = $ng_start;
	$ok = $n;
	while ($ok - $ng > 1) {
		$mid = intdiv($ok + $ng, 2);
		if($as[$mid] >= $target) {
			$ok = $mid;
		} else {
			$ng = $mid;
		}
	}

	if($ok === -1 || $ok === $n) {
		echo '-1' . PHP_EOL;
		exit;
	}
	$ans += $as[$ok];
	$ng_start = $ok;
}

echo $ans . PHP_EOL;
