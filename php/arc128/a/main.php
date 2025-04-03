<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$dp = array_fill(0, $n + 1, array_fill(0, 2, PHP_INT_MIN));
$dp[0][0] = 1;
$dp[0][1] = 0;

for($i = 1; $i <= $n; $i++) {
	for($j = 0; $j < 2; $j++) {
		$j_rev = 1 - $j;
		// 何もしない
		$dp[$i][$j] = max($dp[$i][$j], $dp[$i - 1][$j]);

		// 移転
		if($j === 0) {
			$exchange = $dp[$i - 1][$j] * $as[$i - 1];
		} else {
			$exchange = $dp[$i - 1][$j] / $as[$i - 1];
		}
		$dp[$i][$j_rev] = max($dp[$i][$j_rev], $exchange);
	}
}

https://atcoder.jp/contests/past202004-open