<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$dps = array_fill(0, $n + 1, ['odd' => PHP_INT_MIN, 'even' => PHP_INT_MIN]);
//$dps[0]['odd'] = 0;
$dps[0]['even'] = 0;

for($i = 1; $i < $n + 1; $i++) {
    // 逃がす
    $dps[$i]['odd'] = max($dps[$i]['odd'], $dps[$i - 1]['odd']);
    $dps[$i]['even'] = max($dps[$i]['even'], $dps[$i - 1]['even']);

    // 倒す
    $dps[$i]['odd'] = max($dps[$i]['odd'], $dps[$i - 1]['even'] + $as[$i - 1]); // 奇数回目
    $dps[$i]['even'] = max($dps[$i]['even'], $dps[$i - 1]['odd'] + $as[$i - 1] * 2); // 偶数回目
}

echo max($dps[$n]) . PHP_EOL;


















//$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//
//
//
//$dp = array_fill(0, $n, array_fill(0, 2, 0));
//$dp[-1][0] = 0;
//for($i = 0; $i < $n; $i++) {
//	// 前回偶数
//	// 倒した
//	$dp[$i][1] = max($dp[$i][1], $dp[$i - 1][0] + $as[$i]);
//
//	// 倒してない
//	$dp[$i][0] = max($dp[$i][0], $dp[$i - 1][0]);
//
//	if($i === 0) {
//		continue;
//	}
//
//	// 前回奇数
//	// 倒した
//	$dp[$i][0] = max($dp[$i][0], $dp[$i - 1][1] + $as[$i] * 2);
//
//	// 倒してない
//	$dp[$i][1] = max($dp[$i][1], $dp[$i - 1][1]);
//}
//
//echo max($dp[$n - 1]) . PHP_EOL;
