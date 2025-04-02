<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $k] = fscanf(STDIN, "%d %d");
$xys = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

// ダブリング
define('LEVELS', 30);
$dp = array_fill(0, LEVELS, array_fill(0, $n, null));
for ($j = 0; $j < $n; $j++) {
	$dp[0][$j] = $xys[$j] - 1;
}
// 前処理
for ($i = 1; $i < LEVELS; $i++) {
	for ($j = 0; $j < $n; $j++) {
		$dp[$i][$j] = $dp[$i - 1][$dp[$i - 1][$j]];
	}
}

// クエリ処理
$array = [];
foreach ($xys as $x => $y) {
	$place_cur = $x;
	for ($i = LEVELS - 1; $i >= 0; $i--) {
		if (((pow(2, $k) % pow(2, $n) >> $i) & 1) === 1) {
			$place_cur = $dp[$i][$place_cur];
		}
	}
	$array[] = $place_cur + 1;
}

echo implode(' ', $array) . PHP_EOL;





















