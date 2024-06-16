<?php

[$n] = fscanf(STDIN, "%d");
$as = explode(' ', trim(fgets(STDIN)));
$bs = explode(' ', trim(fgets(STDIN)));
$cs = explode(' ', trim(fgets(STDIN)));

sort($as, SORT_NUMERIC);
sort($bs, SORT_NUMERIC);
sort($cs, SORT_NUMERIC);

// b より小さい最大の a と、b より大きい最小の c の位置を管理
// 数列はソート済みであるので、これらの値は単調に増加する
$index_a = 0;
$index_c = 0;
$ans = 0;

for ($i = 0; $i < $n; $i++) {
	while ($index_a < $n && $as[$index_a] < $bs[$i]) {
		$index_a++;
	}
	while ($index_c < $n && $cs[$index_c] <= $bs[$i]) {
		$index_c++;
	}
	// a の取りうる範囲: [0, index_a)
	$range_a = $index_a;
	// c の取りうる範囲: [index_c, n)
	$range_c = $n - $index_c;
	$ans += $range_a * $range_c;
}

echo $ans . "\n";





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




