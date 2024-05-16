<?php
/**
 * Created by IntelliJ IDEA.
 * User: Takashi
 * Date: 2024/05/2024/05/16
 * Time: 02:47
 */

[$n, $l] = fscanf(STDIN, "%d %d");
$xs = explode(' ', trim(fgets(STDIN)));
$ts = explode(' ', trim(fgets(STDIN)));

$hurdles = array_fill(1, $l + 1, false);
foreach ($xs as $x) {
	$hurdles[$x] = true;
}

$memos = array_fill(1, $l + 1, PHP_INT_MAX);
$memos[0] = 0;
$min = null;
for($i = 1; $i <= $l; $i++) {
	$min = PHP_INT_MAX;

	// 走る
	$min = min($memos[$i - 1] + $ts[0], $min);

	// ジャンプ1
	if($i - 2 >= 0) {
		$min = min($memos[$i - 2] + $ts[0] + $ts[1], $min);
	}

	// ジャンプ2
	if($i - 4 >= 0) {
		$min = min($memos[$i - 4] + $ts[0] + $ts[1] * 3, $min);
	}

	if($hurdles[$i]) {
		$min += $ts[2];
	}

	$memos[$i] = $min;
}

// ゴール前でジャンプしている場合は考慮されてにない
//echo $min . PHP_EOL;

// ゴール前でジャンプしている場合
$min = min($memos[$l - 1] + intdiv($ts[0], 2) + intdiv($ts[1], 2)  , $min);
if($l > 1) {
	$min = min($memos[$l - 2] + intdiv($ts[0], 2) + $ts[1] + intdiv($ts[1], 2)  , $min);
}
if($l > 2) {
	$min = min($memos[$l - 3] + intdiv($ts[0], 2) + $ts[1] * 2 + intdiv($ts[1], 2)  , $min);
}

echo $min . PHP_EOL;












































