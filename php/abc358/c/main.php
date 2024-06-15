<?php

//[$n] = fscanf(STDIN, "%d %d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$ss = [];
while ($stdin = trim(fgets(STDIN))) {
	$ss_values = str_split($stdin);
	for($i = 0; $i < count($ss_values); $i++) {
		if($ss_values[$i] === 'o') {
			$ss_values[$i] = 1;
		} else {
			$ss_values[$i] = 0;
		}
	}
	$ss[] = bindec(implode('', $ss_values));
}

$counts = array_fill(0, $n + 1, array_fill(0, 1 << $m, PHP_INT_MAX));
$counts[0][0] = 0;

for($i = 1; $i <= $n; $i++) {
	$set_cur = $ss[$i - 1];

	for($j = 0; $j < 1 << $m; $j++) { // 前回
		// 追加
		$counts[$i][$j | $set_cur] = min(
			$counts[$i][$j | $set_cur],
			$counts[$i - 1][$j] + 1
		);

		// 追加なし
		$counts[$i][$j] = min(
			$counts[$i][$j],
			$counts[$i - 1][$j]
		);
	}
}

echo $counts[$n][(1 << $m) - 1] . PHP_EOL;


// 再帰での解答

//
//$ans = PHP_INT_MAX;
//function hoge($i_bit, $j, $count) {
//	global $n, $m, $ss, $ans;
//
//	// 再帰完了条件
//	if($i_bit === (1 << $m) - 1) {
//		$ans = min($ans, $count);
//	}
//	if($j === $n) {
//		return;
//	}
//
//	// 追加
//	hoge($i_bit | $ss[$j], $j + 1, $count + 1);
//
//	// 追加なし
//	hoge($i_bit, $j + 1, $count);
//}
//
//hoge(0, 0, 0);
//echo $ans . PHP_EOL;



