<?php
////[$n] = fscanf(STDIN, "%d %d");
[$n, $m] = fscanf(STDIN, "%d %d");
$ss = [];
while ($stdin = trim(fgets(STDIN))) {
    $ss[] = $stdin;
}

$dps = array_fill(0, $n + 1, array_fill(0, 1 << $m, PHP_INT_MAX));
$dps[0][0] = 0;
for($i = 1; $i <= $n; $i++) {
    $bit_cur = str_replace('o', '1', $ss[$i - 1]);
    $bit_cur = str_replace('x', '0', $bit_cur);
    $bit_cur = bindec($bit_cur);

    for($bit_pre = 0; $bit_pre < (1 << $m); $bit_pre++) {
        // 追加あり
        $dps[$i][$bit_cur | $bit_pre] = min($dps[$i][$bit_cur | $bit_pre], $dps[$i - 1][$bit_pre] + 1);

        // 追加なし
        $dps[$i][$bit_pre] = min($dps[$i][$bit_pre], $dps[$i - 1][$bit_pre]);
    }
}

echo $dps[$n][(1 << $m) - 1] . PHP_EOL;





//
////[$n] = fscanf(STDIN, "%d %d");
//[$n, $m] = fscanf(STDIN, "%d %d");
////$as = explode(' ', trim(fgets(STDIN)));
//$ss = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$ss_values = str_split($stdin);
//	for($i = 0; $i < count($ss_values); $i++) {
//		if($ss_values[$i] === 'o') {
//			$ss_values[$i] = 1;
//		} else {
//			$ss_values[$i] = 0;
//		}
//	}
//	$ss[] = bindec(implode('', $ss_values));
//}
//
//$s_count_min = PHP_INT_MAX;
//for($i = 0; $i < 1 << $n; $i++) {
//    $s_bit = 0;
//    $s_count = 0;
//    for($s = 0; $s < count($ss); $s++) {
//        if((($i >> $s) & 1) === 1) {
//            $s_bit = $s_bit | $ss[$s];
//            $s_count++;
//        }
//    }
//    if($s_bit === (1 << $m) - 1) {
//        $s_count_min = min($s_count_min, $s_count);
//    }
//}
//echo $s_count_min . PHP_EOL;




//$dps[0][0] = 0;
//
//for($i = 1; $i <= $n; $i++){
//    // 1から開始
//
//    // あらかじめbit演算できるように処理して置く
//    $s_bit_plus = $ss[$i - 1];
//
//    for($j = 0; $j < (1 << $m); $j++){ // 前回の合計のbitmask
//        // 追加
//        $dps[$i][$j | $s_bit_plus] = min(
//            $dps[$i][$j | $s_bit_plus],
//            $dps[$i - 1][$j] + 1
//        );
//
//        // 追加なし
//        $dps[$i][$j] = min($dps[$i][$j], $dps[$i - 1][$j]);
//    }
//}
//
//echo $dps[$n][(1 << $m) - 1] . PHP_EOL;



//
//$counts = array_fill(0, $n + 1, array_fill(0, 1 << $m, PHP_INT_MAX));
//$counts[0][0] = 0;
//
//for($i = 1; $i <= $n; $i++) {
//	$set_cur = $ss[$i - 1];
//
//	for($j = 0; $j < 1 << $m; $j++) { // 前回
//		// 追加
//		$counts[$i][$j | $set_cur] = min(
//			$counts[$i][$j | $set_cur],
//			$counts[$i - 1][$j] + 1
//		);
//
//		// 追加なし
//		$counts[$i][$j] = min(
//			$counts[$i][$j],
//			$counts[$i - 1][$j]
//		);
//	}
//}
//
//echo $counts[$n][(1 << $m) - 1] . PHP_EOL;
//
//
//// 再帰での解答
//
////
////$ans = PHP_INT_MAX;
////function hoge($i_bit, $j, $count) {
////	global $n, $m, $ss, $ans;
////
////	// 再帰完了条件
////	if($i_bit === (1 << $m) - 1) {
////		$ans = min($ans, $count);
////	}
////	if($j === $n) {
////		return;
////	}
////
////	// 追加
////	hoge($i_bit | $ss[$j], $j + 1, $count + 1);
////
////	// 追加なし
////	hoge($i_bit, $j + 1, $count);
////}
////
////hoge(0, 0, 0);
////echo $ans . PHP_EOL;
//
//
//
