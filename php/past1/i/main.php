<?php

[$n, $m] = fscanf(STDIN, "%d %d");
$scs = [];
$maps = [];
while ([$s, $c] = fscanf(STDIN, "%s %d")) {
	$scs[] = [$s, $c];
	// ビット演算子
	$binary = str_replace(['Y', 'N'], ['1', '0'], $s);
	$decimal = bindec($binary);
	$maps[] = [$decimal, $c];
}


//$sのパターンをキーとする状態の保存(min c

$memos = []; // TODO メモ化できない？
$min = PHP_INT_MAX;
function purchase($i, $b, $cost) {
	global $n, $m, $maps, $memos, $min;

	// 再帰完了条件
	if($b === pow(2, $n) - 1) {
		$min = min($min, $cost);
		return;
	}
	if($i === $m) {
		return;
	}

	$b_cur = $maps[$i][0];
	$cost_cur = $maps[$i][1];

	// 加える
	purchase($i + 1, $b | $b_cur, $cost + $cost_cur);

	// 加えない
	purchase($i + 1, $b, $cost);
}

purchase(0, 0, 0);
if($min === PHP_INT_MAX) {
	echo -1 . PHP_EOL;
} else {
	echo $min . PHP_EOL;
}


