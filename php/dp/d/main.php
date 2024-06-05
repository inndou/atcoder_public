<?php


[$n, $w] = fscanf(STDIN, "%d %d");
$maps = [];
while ($stdin = trim(fgets(STDIN))) {
	$maps[] = explode(' ', $stdin);
}

// TODO 模範解答に近い
//$key_weight_values = array_fill(0, $n + 1, array_fill(0, $w + 1, -PHP_INT_MAX));
//// -PHP_INT_MAXと実際の値の最大値を計算した場合、常に実際の値が残る
//// キー・重さの上限まで作成
//$key_weight_values[0][0] = 0;
//
//for($i = 1; $i <= $n; $i++) {
//	// 1から開始
//	for($j = 0; $j <= $w; $j++) { // 今回の合計の重さ
//		// 重さの上限のループを行うことで、重さの条件をクリア
//		$weight_plus = $maps[$i - 1][0];
//		$value_plus = $maps[$i - 1][1];
//		// 追加
//		if($j - $weight_plus >= 0) {
//			$key_weight_values[$i][$j] = max(
//				$key_weight_values[$i][$j],
//				$key_weight_values[$i - 1][$j - $weight_plus] + $value_plus
//			);
//		}
//
//		// 追加なし
//		$key_weight_values[$i][$j] = max($key_weight_values[$i][$j], $key_weight_values[$i - 1][$j]);
//	}
//}
//
//echo max($key_weight_values[$n]) . PHP_EOL;







// TODO なかなか良い回答
$key_weight_values[-1][0] = 0;
foreach ($maps as $key => $map_values) {

	$weight_plus = $map_values[0];
	$value_plus = $map_values[1];

	foreach($key_weight_values[$key - 1] as $weight_total_prev => $value_total_prev) { // 前回の合計の重さ
		// 前回の合計の重さがある分だけ処理することで、負荷が減少
		if($weight_total_prev + $weight_plus <= $w) {
			$key_weight_values[$key][$weight_total_prev + $weight_plus]
				= isset($key_weight_values[$key][$weight_plus + $weight_total_prev])
				? max($key_weight_values[$key][$weight_plus + $weight_total_prev], $value_total_prev + $value_plus)
				: $value_total_prev + $value_plus;
		}

		$key_weight_values[$key][$weight_total_prev]
			= isset($key_weight_values[$key][$weight_total_prev])
			? max($key_weight_values[$key][$weight_total_prev], $value_total_prev)
			: $value_total_prev;
	}
}

echo max($key_weight_values[$key]) . PHP_EOL;











//$key_weight_values[0] = 0;
//foreach ($maps as $key => $map_values) {
//	$weight_cur = $map_values[0];
//	$value_cur = $map_values[1];
//
//	foreach ($key_weight_values as $weight_prev => $value_prev) {
//		// あり
//		if($weight_prev + $weight_cur <= $w) {
//			if(isset($key_weight_values[$weight_prev + $weight_cur]) === true) {
//				$key_weight_values[$weight_prev + $weight_cur]
//					= max($key_weight_values[$weight_prev + $weight_cur], $value_prev + $value_cur);
//			} else {
//				$key_weight_values[$weight_prev + $weight_cur] = $value_prev + $value_cur;
//			}
//		}
//
//		// なし
//		if(isset($key_weight_values[$weight_prev]) === true) {
//			$key_weight_values[$weight_prev] = max($key_weight_values[$weight_prev], $value_prev);
//		} else {
//			$key_weight_values[$weight_prev] = $value_prev;
//		}
//	}
//}
//
//$max = 0;
//echo max($key_weight_values) . PHP_EOL;



























