<?php

[$n, $q] = fscanf(STDIN, "%d %d");
$a = trim(fgets(STDIN));
$as = explode(' ' ,$a);
$xys = [];
while ($line = trim(fgets(STDIN))) {
	$xys[] = explode(' ', $line);
}


define('LEVELS', 30);
$dp = array_fill(0, LEVELS, array_fill(0, $n, null));
for ($j = 0; $j < $n; $j++) {
	$dp[0][$j] = $as[$j] - 1;
}
// 前処理
for ($i = 1; $i < LEVELS; $i++) {
	for ($j = 0; $j < $n; $j++) {
		$dp[$i][$j] = $dp[$i - 1][$dp[$i - 1][$j]];
	}
}

// クエリ処理
foreach ($xys as $xy) {
	[$x, $y] = $xy;
	$place_cur = $x - 1;
	for ($i = 29; $i >= 0; $i--) {
		if ((($y >> $i) & 1) == 1) {
			$place_cur = $dp[$i][$place_cur];
		}
	}
	echo ($place_cur + 1) . PHP_EOL;
}







//
//for($i = 0; $i < $n; $i++) {
//	$dp[0][$i] = $as[$i] - 1;
//}
//
//for($i = 1; $i < 30; $i++) {
//	for($j = 0; $j < $n; $j++) {
//		$dp[$i][$j] = $dp[$i - 1][$dp[$i - 1][$j]];
//	}
//}
//
//$hoga = decbin(5);
//
//$hoge = '';