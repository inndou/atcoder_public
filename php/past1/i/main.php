<?php

[$n, $m] = fscanf(STDIN, "%d %d");

$scs = [];
while ([$s_bin, $c] = fscanf(STDIN, '%s %d')){
	$s_bin = bindec(str_replace(['Y', 'N'], ['1', '0'],$s_bin));
	$scs[] = [$s_bin, $c];
}

// YNのビットマスクへの変換

$n_bit = 1 << $n;

$costs = array_fill(0, $m + 1, array_fill(0, $n_bit, PHP_INT_MAX)); // 1減らす
// -PHP_INT_MAXと実際の値の最大値を計算した場合、常に実際の値が残る
// キーの上限まで作成(bitmaskの上限は作成しない)
$costs[0][0] = 0;

for($i = 1; $i <= $m; $i++){
	// 1から開始

	$s_bin_plus = $scs[$i - 1][0];
	$c_plus = $scs[$i - 1][1];

	for($j = 0; $j < $n_bit; $j++){ // 今回の合計のbitmask
		// 追加
		$costs[$i][$j | $s_bin_plus] = min(
			$costs[$i][$j | $s_bin_plus],
			$costs[$i - 1][$j] + $c_plus
		);

		// 追加なし
		$costs[$i][$j] = min($costs[$i][$j], $costs[$i - 1][$j]);
	}
}

if( $costs[$m][$n_bit - 1] === PHP_INT_MAX) {
	echo '-1' . PHP_EOL;
	exit;
}
echo $costs[$m][$n_bit - 1] . PHP_EOL;





