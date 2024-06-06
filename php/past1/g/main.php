<?php

[$n] = fscanf(STDIN, "%d");

$maps = [];
for($i_bit = 0; $i_bit < $n -1; $i_bit++) {
	// 添字を合わせるために0をダミーとして入れている(値は何でもok)
	$values = array_fill(0, $i_bit + 1, 0);
	$values = array_merge($values, explode(" ", trim(fgets(STDIN))));
	$maps[] = $values;
}

$n_bit = 1 << $n;

// グループが重複しているか
function hasDuplicate($n_bit, $i) {
	if (($n_bit & (1 << $i)) > 0) {
		return true;
	}
	return false;
}

// 1グループの幸福度
$happy = array_fill(0, $n_bit, 0); // issetの判定の省略
for($i_bit = 0; $i_bit < $n_bit; $i_bit++) {
	for($j = 0; $j < $n; $j++) {
		for($k = $j + 1; $k < $n; $k++) { // 必要な箇所まででOK
			if (hasDuplicate($i_bit, $j) && hasDuplicate($i_bit, $k)) {
				$happy[$i_bit] += $maps[$j][$k];
			}
		}
	}
}

// 3グループの幸福度
$max = -PHP_INT_MAX;
for($i_bit = 0; $i_bit < $n_bit; $i_bit++) { // 1グループ目
	for($j_bit = 0; $j_bit < $n_bit; $j_bit++) { // 2グループ目
		// 1グループ目・2グループ目の重複の場合、抜け出す
		if(($i_bit & $j_bit) > 0) {
			continue;
		}
		$k_bit = $n_bit - 1 - ($i_bit | $j_bit); // 3グループ目(補集合)

		$max = max($max, $happy[$i_bit] + $happy[$j_bit] + $happy[$k_bit]);
	}
}

echo $max . PHP_EOL;























//// 集合としてあり得るものの個数。pow(2, $N) でも同じ
//$bit_max = 1 << $n;
//
//// happy[$n]:$n で表現される集合をグループにしたときの幸福度
//$happy = array_fill(0, $bit_max, 0);
//
//// $n で表現される集合に要素 $i が含まれるかを判定して True/False を返す関数
//function has_bit($n, $i) {
//	return ($n & (1 << $i)) > 0;
//}
//
//// happy の値を前もって計算する
//for ($b = 0; $b < $bit_max; $b++) {
//	for ($i = 0; $i < $n; $i++) {
//		for ($j = $i + 1; $j < $n; $j++) {
//			if (has_bit($b, $i) && has_bit($b, $j)) {
//				$happy[$b] += $maps[$i][$j];
//			}
//		}
//	}
//}
//
//// 答えの値。非常に小さい値で初期化して、max で更新する
//$ans = -PHP_INT_MAX;
//
//for ($b1 = 0; $b1 < $bit_max; $b1++) {
//	for ($b2 = 0; $b2 < $bit_max; $b2++) {
//		// $n1 と $n2 で重複があれば無視する
//		if ($b1 & $b2 > 0) {
//			continue;
//		}
//
//		// $n3 を補集合として求めて答えを更新する
//		$n3 = $bit_max - 1 - ($b1 | $b2);
//		$ans = max($ans, $happy[$b1] + $happy[$b2] + $happy[$n3]);
//	}
//}
//
//echo $ans . PHP_EOL;