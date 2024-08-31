<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$as = array_map('intval', explode(' ', trim(fgets(STDIN))));



$dp = array_fill(0, $n, array_fill(0, 2, 0));
$dp[-1][0] = 0;
for($i = 0; $i < $n; $i++) {
	// 前回偶数
	// 倒した
	$dp[$i][1] = max($dp[$i][1], $dp[$i - 1][0] + $as[$i]);

	// 倒してない
	$dp[$i][0] = max($dp[$i][0], $dp[$i - 1][0]);

	if($i === 0) {
		continue;
	}

	// 前回奇数
	// 倒した
	$dp[$i][0] = max($dp[$i][0], $dp[$i - 1][1] + $as[$i] * 2);

	// 倒してない
	$dp[$i][1] = max($dp[$i][1], $dp[$i - 1][1]);
}

echo max($dp[$n - 1]) . PHP_EOL;
