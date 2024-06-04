
<?php


[$n, $w] = fscanf(STDIN, "%d %d");
$maps = [];
while ($stdin = trim(fgets(STDIN))) {
	$maps[] = explode(' ', $stdin);
}

$key_weight_values = [];
for($i = -1; $i < $n; $i++) { // 荷物の番号
	// TODO 重さの上限まで作成
	$key_weight_values[$i] = array_fill(0, $w + 1, -PHP_INT_MAX);
}
$key_weight_values[-1][0] = 0;

for($i = 0; $i < $n; $i++) { // 荷物の番号
	// 重さの上限までOK
	for($j = 0; $j <= $w; $j++) { // TODO 今回の合計した重さ TODO 重さの範囲でループすることで重さの条件をクリア
		$weight_total = $j;
		$weight_plus = $maps[$i][0];
		$value_plus = $maps[$i][1];
		// 追加
		// TODO maxの場合、-PHP_INT_MAXの値よりも実際の値が優先される
		if($weight_total - $weight_plus >= 0) {
			$key_weight_values[$i][$weight_total] = max(
				$key_weight_values[$i - 1][$weight_total - $weight_plus] + $value_plus,
				$key_weight_values[$i][$weight_total]
			);
		}

		// 追加なし
		$key_weight_values[$i][$weight_total] = max($key_weight_values[$i][$weight_total], $key_weight_values[$i - 1][$weight_total]);
	}
}

echo max($key_weight_values[$i - 1]) . PHP_EOL;

























//$key_weight_values[-1][0] = 0;
//foreach ($maps as $key => $map_values) {
//	$weight_cur = $map_values[0];
//	$value_cur = $map_values[1];
//
//	foreach($key_weight_values[$key - 1] as $weight_prev => $value_prev) {
//		if($weight_prev + $weight_cur <= $w) {
//			$key_weight_values[$key][$weight_prev + $weight_cur]
//				= isset($key_weight_values[$key][$weight_cur + $weight_prev])
//				? max($key_weight_values[$key][$weight_cur + $weight_prev], $value_prev + $value_cur)
//				: $value_prev + $value_cur;
//		}
//
//		if(isset($key_weight_values[$key][$weight_prev]) === true) {
//			$key_weight_values[$key][$weight_prev] = max($key_weight_values[$key][$weight_prev], $value_prev);
//		} else {
//			$key_weight_values[$key][$weight_prev] = $value_prev;
//		}
//	}
//}
//
//echo max($key_weight_values[$key]) . PHP_EOL;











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



























