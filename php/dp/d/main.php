
<?php

[$n, $w] = fscanf(STDIN, "%d %d");
$maps = [];
while ($stdin = trim(fgets(STDIN))) {
	$maps[] = explode(' ', $stdin);
}



$key_weight_values[-1][0] = 0;
foreach ($maps as $key => $map_values) {
	$weight_cur = $map_values[0];
	$value_cur = $map_values[1];

	foreach($key_weight_values[$key - 1] as $weight_prev => $value_prev) {
		if($weight_prev + $weight_cur <= $w) {
			if(isset($key_weight_values[$key][$weight_prev + $weight_cur]) === true) {
				$key_weight_values[$key][$weight_prev + $weight_cur]
					= max($key_weight_values[$key][$weight_cur + $weight_prev], $value_prev + $value_cur);
			} else {
				$key_weight_values[$key][$weight_prev + $weight_cur]
					= $value_prev + $value_cur;
			}
		}

		if(isset($key_weight_values[$key][$weight_prev]) === true) {
			$key_weight_values[$key][$weight_prev] = max($key_weight_values[$key][$weight_prev], $value_prev);
		} else {
			$key_weight_values[$key][$weight_prev] = $value_prev;
		}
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



























