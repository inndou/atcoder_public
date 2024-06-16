<?php

[$n] = fscanf(STDIN, "%d");
$as = explode(' ', trim(fgets(STDIN)));
$bs = explode(' ', trim(fgets(STDIN)));
$cs = explode(' ', trim(fgets(STDIN)));

sort($as, SORT_NUMERIC);
sort($bs, SORT_NUMERIC);
sort($cs, SORT_NUMERIC);

// 清書

$a_end = 0;
$c_start = 0;
$ans = 0;

for ($i = 0; $i < $n; $i++) { // b毎のループ
	// $a_endの調査
	while ($a_end < $n && $as[$a_end] < $bs[$i]) {
		$a_end++;
	}
	// $c_startの調査
	while ($c_start < $n && $cs[$c_start] <= $bs[$i]) {
		$c_start++;
	}
	$a_range = $a_end;
	$c_range = $n - $c_start;
	$ans += $a_range * $c_range;
}

echo $ans . PHP_EOL;





// 未完遂

//$ans = 0;
//$j_start = 0;
//for($i = 0; $i < $n; $i++){
//	$k_start = 0;
//	$j_is_over = false;
//	for($j = $j_start; $j < $n; $j++) {
//		// 下段・中段
//		if ($cs[$i] >= $bs[$j]) { // 行けないときの数
//			if($j != $n - 1) {
//				continue;
//			} else {
//				$j_is_over = true;
//			}
//		}
//		$js_start_cur = $j;
////		$j_start = $j;
//		$k_is_over = false;
//
//		for ($k = $k_start; $k < $n; $k++) {
//			// 中段：上段
//			if($bs[$j] >= $as[$k]) {
//				if($k != $n - 1) {
//					continue;
//				} else {
//					$k_is_over = true;
//				}
//			}
//			$ks_start_cur = $k;
//			$k_start = $k;
//
//			if($j_is_over) {
//				$j++;
//			}
//			if($k_is_over) {
//				$k++;
//			}
//			$ans += ($k);
//			continue 2; // 中段まで抜ける
//		}
//	}
//}
//
//echo $ans . PHP_EOL;




