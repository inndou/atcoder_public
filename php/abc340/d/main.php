<?php


[$n] = fscanf(STDIN, "%d");
$abx = [];
while ($stdin = trim(fgets(STDIN))) {
	[$a, $b, $x] = explode(' ', $stdin);
	$abx[] = [$a, $b, $x];
}


$maps = [];
foreach ($abx as $key => $abx_values) {
	$a = $abx_values[0];
	$b = $abx_values[1];
	$x = $abx_values[2];
	$maps[$key + 2][] = [$key + 1, $a];
	$maps[$x][] = [$key + 1 , $b];
}


$memo = [];

function hoge($stage, $second) { // TODO 配列のコピーが原因 かといってメモカだとループの部分を省略できない(メモ化しても繰り返す)
	global $memo, $uvc;
	// 再起完了条件
	if($stage === 1) {
		return $second;
	}

	$min = PHP_INT_MAX;

	foreach ($uvc[$stage] as $key => $stage_second_prevs) {
		$stage_prev = $stage_second_prevs[0];
		$second_prev = $stage_second_prevs[1];
		unset($uvc[$stage][$key]);
		$second_tmp = min(recurse($stage_prev, $second_prev, $uvc) + $second, $min);
		$min = min($second_tmp, $min);
	}

	return $min;
}

echo recurse($n, 0, $maps) . PHP_EOL;