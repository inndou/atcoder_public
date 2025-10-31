<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$digit_max = 4; // TODO
$cums_1s = array_fill(0, $n + 1, []);
$cums_1s[0] = array_fill(0, $digit_max, 0);

for($i = 1; $i <= $n; $i++) {
    $a = $as[$i - 1];
    $a_sum = 0;
    $cums_1s[$i] = $cums_1s[$i - 1];
    for($j = 0; $j < $digit_max; $j++) {
        if((($a >> $j) & 1) == 1) {
            $cums_1s[$i][$j] += 1;
        }
    }
}

// 数値化したものの再度の累積和
$cums_2s = array_fill(0, $n + 1, 0);
for($i = 1; $i < $n; $i++) {
    $lines = $cums_1s[$i + 1];
    $cums_2s[$i] = $cums_2s[$i - 1];
    $value = 1;
    for($j = 0; $j < $digit_max; $j++) {
        if($lines[$j] % 2 === 1) {
            $cums_2s[$i] += $value;
        }
        $value *= 2;
    }
}
$hoge = '';







//$ans = 0;
//for($i = 0; $i < $n - 1; $i++) {
//
//	$inner = 0;
//	for($j = $i + 1; $j < $n; $j++) {
//		if($j === $i + 1) {
//			$inner = $as[$j];
//			continue;
//		}
//		$inner = $inner ^ $as[$j];
//	}
//}



// TODO 各桁の累積和では? そのあと各桁が奇数か偶数か
//  累積和から、10 ** 5 ** 2 とならないようにする(imos法などでも10 ** 5 ** 2)
//    累積和から各桁のsumを求めて、そのあと各桁が奇数か偶数か(奇数の場合、ビットが立つ)、そのあとビットの数で合計して和を求める