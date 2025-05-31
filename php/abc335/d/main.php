<?php


[$n] = fscanf(STDIN, "%d");


$loop_max = intdiv($n - 1, 2);
$maps = array_fill(0, $n, array_fill(0, $n, 'T'));
$x = 0;
$y = 0;
$k = 1;
$block_max_initial = $n - 1;
$block_max = $block_max_initial;

for($i = 0; $i < $loop_max * 4; $i++) { // 辺
    $dir = $i % 4;
    for($j = 0; $j < $block_max; $j++) { // ブロック
        $maps[$y][$x] = $k;
        $k++;
        if ($dir === 0) {
            $x++;
        } else if ($dir === 1) {
            $y++;
        } else if ($dir === 2) {
            $x--;
        } else if ($dir === 3) {
            $y--;
        }
    }
    if($dir === 3) {
        $block_max -= 2;
        $x++; $y++;
    }
}

for($i = 0; $i < $n; $i++) {
    echo implode(' ', $maps[$i]) . PHP_EOL;
}













//$maps = [];
//$i = 0;
//$j = 0;
//$num = 1;
//$proceed = function($di, $dj) use (&$maps, &$i, &$j, &$num){
//	$maps[$i][$j] = $num;
//	$num++;
//	$i += $di;
//	$j += $dj;
//};
//
//for($k = $n - 1; $k > 0; $k -= 2) { // 変数の切り替え
//	for($l = 0; $l < $k; $l++) {
//		$proceed(0, 1); // 右
//	}
//	for($l = 0; $l < $k; $l++) {
//		$proceed(1, 0); // 下
//	}
//	for($l = 0; $l < $k; $l++) {
//		$proceed(0, -1); // 左
//	}
//	for($l = 0; $l < $k - 1; $l++) {
//		$proceed(-1, 0); // 上
//	}
//	$proceed(0, 1); // 一つだけ進む
//}
//
//
//for($i = 0; $i < $n; $i++) {
//	for($j = 0; $j < $n; $j++) {
//		if(isset($maps[$i][$j]) === true) {
//			echo $maps[$i][$j] . ' ';
//		} else {
//			echo 'T ';
//		}
//	}
//	echo PHP_EOL;
//}
//
//
//# 進む数だけ数えればいいのでシンプル
//
//
//
////$maps = [];
////$tmp = function($k, $x_start, $x_end, $y_start, $y_end, $size = 5, $count = 0) use (&$tmp, &$maps){
////	// 再起完了条件
////	if($k == 25) {
////		return;
////	}
////
////
////
////	if($count % 4  === 1 || $count % 4 === 2) {
////		for($i = $y_start; $i < $y_end; $i++) {
////			for($j = $x_start; $j < $x_end; $j++) {
////				$maps[$i][$j] = $k;
////				$k++;
////			}
////		}
////	} else {
////		for($i = $y_start; $i > $y_end; $i--) {
////			for($j = $x_start; $j > $x_end; $j--) {
////				$maps[$i][$j] = $k;
////				$k++;
////			}
////		}
////	}
////
////
////
////	if($count % 4 === 1) {
////		$x_start_next = $x_end - 1;
////		$x_end_next = $x_end;
////		$y_start_next = $x_start;
////		$y_end_next = $x_end;
////	} else if($count % 4 === 2) {
////		$x_start_next = $y_end - 2;
////		$x_end_next = $y_start - 2;
////		$y_start_next = $x_end - 1;
////		$y_end_next = $x_end - 2;
////	}  else if($count % 4 === 3) {
////		$x_start_next = $x_end + 1;
////		$x_end_next = $x_end + 0;
////		$y_start_next = $x_start;
////		$y_end_next = $x_end + 1;
////	} else if($count % 4 === 0) {
////		$x_start_next = $y_end + 1;
////		$x_end_next = $y_start + 1;
////		$y_start_next = $x_end + 2;
////		$y_end_next = $x_end + 3;
////	}
////
////	$tmp($k, $x_start_next, $x_end_next, $y_start_next, $y_end_next, $size, $count + 1);
////};
////
////$maps[0][0] = 1;
////$tmp(2, 1, 5, 0, 1, 5, 1);
