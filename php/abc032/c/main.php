<?php

[$n, $k] = fscanf(STDIN, "%d %d");

$ss = [];
while ([$s] = fscanf(STDIN, "%d")) {
	$ss[] = $s;
}

$end = 0;
$ans = PHP_INT_MIN;
$prod = 1;
for($start = 0; $start < $n; $start++) {
    while($end < $n && $prod * $ss[$end] <= $k) {
        if($ss[$end] === 0) {
            echo $n . PHP_EOL;
            exit;
        }

        // 処理
        $prod *= $ss[$end];
        // 更新
        $end++;
    }

    // 覗きなし
    $ans = max($ans, $end - $start);

    if($end - $start > 0) { // 半開区間あり
        $prod /= $ss[$start];
    } else { // 半開区間なし
        $end++;
    }
}

echo $ans . PHP_EOL;



//// 0が含まれていた場合、すべてを含む
//if (in_array(0, $ss)) {
//	echo $n . PHP_EOL;
//	exit;
//}
//
//$prod = 1;
//$ans = 0;
//$start = 0;
//$end = 0;
//
//for($start = 0; $start < $n; $start++) {
//	// 完了を進める
//	while ($end < $n && $prod * $ss[$end] <= $k) {
//		$prod *= $ss[$end];
//		$end++;
//	}
//
//	$ans = max($ans, $end - $start);
//
//	if($end - $start > 0) {
//		$prod /= $ss[$start];
//	} else {
//		// 開始と完了が同じ場合は完了を進める
//		// $prodは1である
//		$end++;
//	}
//}
//
//echo $ans . PHP_EOL;
//
//
//
//
//
//
//
//
//
////while ($start < $n && $end < $n) {
////	// 終了を進めるとき進めるかどうかを判定
////	$start_value = $ss[$start];
////	$end_value = $ss[$end];
////	if($end_value === 0) {
////		$ans = $n;
////		break;
////	}
////	// 尺取り法
////	if($prod * $end_value <= $k) {
////		$prod *= $end_value;
////		$ans = max($ans, $end - $start + 1);
////		$end++;
////	} else {
////		$prod /= $start_value;
////		$start++;
////		if ($start > $end) {
////			$end = $start;
////			$prod = 1;
////		}
////	}
////}
////echo $ans . PHP_EOL;