<?php

[$n, $l] = fscanf(STDIN, "%d %d");
$xs = explode(' ', trim(fgets(STDIN)));
$x_dists = [];
foreach($xs as $x) {
	$x_dists[$x] = true;
}
$ts = explode(' ', trim(fgets(STDIN)));


$dists = [];
$dists[-4] = 0;
$dists[-3] = 0;
$dists[-2] = 0;
$dists[-1] = 0;
$dists[0] = 0;
for($i = 0; $i < $l; $i++) {
	$dists[$i] = PHP_INT_MAX;
	$dists[$i] = min($dists[$i], $dists[$i - 1] + (int)$ts[0]);
	if($i >= 1) { // TODO この部分がキモ
		$dists[$i] = min($dists[$i], $dists[$i - 2] + (int)$ts[0] + (int)$ts[1]);
	}
	if($i >= 3) {
		$dists[$i] = min($dists[$i], $dists[$i - 4] + (int)$ts[0] + (int)$ts[1] * 3);
	}

	// ハードルがあった場合
	if(isset($x_dists[$i + 1]) === true)  {
		$dists[$i] += (int)$ts[2];
	}
}

//// ゴール前でジャンプしている場合
//$dists[$l - 1] = min(
//	$dists[$l - 1],
//	$dists[$l - 2] + intdiv((int)$ts[0], 2) + intdiv((int)$ts[1], 2), // 1つまえ
//	$dists[$l - 3] + intdiv((int)$ts[0], 2) + (int)$ts[1] + intdiv((int)$ts[1], 2), // 2つまえ
//	$dists[$l - 4] + intdiv((int)$ts[0], 2) + (int)$ts[1] * 2 + intdiv((int)$ts[1], 2), // 3つまえ
//);

echo $dists[$l - 1] . PHP_EOL;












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

//// ゴール前でジャンプしている場合
//$min = min($memos[$l - 1] + intdiv($ts[0], 2) + intdiv($ts[1], 2)  , $min);
//if($l > 1) {
//	$min = min($memos[$l - 2] + intdiv($ts[0], 2) + $ts[1] + intdiv($ts[1], 2)  , $min);
//}
//if($l > 2) {
//	$min = min($memos[$l - 3] + intdiv($ts[0], 2) + $ts[1] * 2 + intdiv($ts[1], 2)  , $min);
//}

echo $min . PHP_EOL;












































