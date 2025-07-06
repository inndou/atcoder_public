<?php


[$h, $w, $k] = fscanf(STDIN, "%d %d %d");
$maps = [];
while ($stdin = trim(fgets(STDIN))) {
	$maps[] = str_split($stdin);
}



// TODO コールバックによるセルへのアクセス方法の切り替えの参考
function maxCircleInLines(int $primary, int $secondary, int $k, callable $cell): int {
    $max = PHP_INT_MIN;
    for ($i = 0; $i < $primary; $i++) {
        $cnt = 0;
        $end = 0;
        for ($start = 0; $start < $secondary; $start++) {
            // スライドウィンドウを k 未満の長さまで伸ばす
            while ($end < $secondary && $end - $start < $k) {
                $v = $cell($i, $end);
                if ($v === 'x') {
                    // 障害物が出たら窓をリセットして再開
                    $start = $end;
                    $end++;
                    $cnt = 0;
                    continue 2;
                }
                if ($v === 'o') {
                    $cnt++;
                }
                $end++;
            }
            // 長さが k に達していれば結果更新
            if ($end - $start === $k) {
                $max = max($max, $cnt);
            }
            // 窓を一歩進める際のカウント調整
            if ($cell($i, $start) === 'o') {
                $cnt--;
            }
        }
    }
    return $max;
}

// --- 入力読み込み ---
[$h, $w, $k] = fscanf(STDIN, "%d %d %d");
$maps = [];
while (($line = trim(fgets(STDIN))) !== '') {
    $maps[] = str_split($line);
}

// --- 横方向 (row 固定, col をスライド) と 縦方向 (col 固定, row をスライド) の両方を実行 ---
$maxRow = maxCircleInLines($h, $w, $k, function($i, $j) use ($maps) {
    return $maps[$i][$j];
});
$maxCol = maxCircleInLines($w, $h, $k, function($i, $j) use ($maps) {
    // 転置アクセス
    return $maps[$j][$i];
});

$result = max($maxRow, $maxCol);
if ($result === PHP_INT_MIN) {
    echo "-1\n";
} else {
    // k - 最大連続'o'数
    echo ($k - $result) . "\n";
}




//$limit = $k;
//$circle_cnt_max = PHP_INT_MIN;
//for($i = 0; $i < $h; $i++) { // 縦
//    $circle_cnt = 0;
//    $end = 0; // 初期化
//    for ($start = 0; $start < $w; $start++) { // 横
//        while ($end < $w && $end - $start < $limit) {
//            // 処理
//            if ($maps[$i][$end] === 'x') { // 留める
//                $start = $end;
//                $end++;
//                $circle_cnt = 0;
//                continue 2;
//            } else if($maps[$i][$end] === 'o') {
//                $circle_cnt++;
//            }
//
//            // 更新
//            $end++;
//        }
//
//        if($end - $start > 0) {
//            if($end - $start === $limit) {
//                $circle_cnt_max = max($circle_cnt_max, $circle_cnt);
//            }
//            if($maps[$i][$start] === 'o') {
//                $circle_cnt--;
//            }
//        } else {
//            $end++;
//        }
//    }
//}
//
//for($i = 0; $i < $w; $i++) { // 縦
//    $circle_cnt = 0;
//    $end = 0; // 初期化
//    for ($start = 0; $start < $h; $start++) { // 横
//        while ($end < $h && $end - $start < $limit) {
//            // 処理
//            if ($maps[$end][$i] === 'x') { // 留める
//                $start = $end;
//                $end++;
//                $circle_cnt = 0;
//                continue 2;
//            } else if($maps[$end][$i] === 'o') {
//                $circle_cnt++;
//            }
//
//            // 更新
//            $end++;
//        }
//
//        if($end - $start > 0) {
//            if($end - $start === $limit) {
//                $circle_cnt_max = max($circle_cnt_max, $circle_cnt);
//            }
//            if($maps[$start][$i] === 'o') {
//                $circle_cnt--;
//            }
//        } else {
//            $end++;
//        }
//    }
//}
//
//if($circle_cnt_max === PHP_INT_MIN) {
//    echo '-1' . PHP_EOL;
//} else {
//    echo $limit - $circle_cnt_max . PHP_EOL;
//}





//$maps = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$maps[] = str_split($stdin);
//}
//
//$hoge = '';
//
//// 横の判断
//$ans = PHP_INT_MAX;
//for($i = 0; $i < $h; $i++) {
//	$queue = new SplQueue();
//	$x_count = 0;
//	$dot_count = 0;
//	$o_count = 0;
//	for($j = 0; $j < $w; $j++) {
//		$in_point = $maps[$i][$j];
//		// マークのカウント
//		if($in_point === 'x') {
//			$x_count++;
//		}
//		if($in_point === '.') {
//			$dot_count++;
//		}
//		if($in_point === 'o') {
//			$o_count++;
//		}
//
//		$queue->enqueue($in_point);
//		if($j + 1 < $k) {
//			continue;
//		}
//
//		if($j + 1 > $k) {
//			$out_point = $queue->dequeue();
//			// マークのカウント
//			if ($out_point === 'x') {
//				$x_count--;
//			}
//			if ($out_point === '.') {
//				$dot_count--;
//			}
//			if ($out_point === 'o') {
//				$o_count--;
//			}
//		}
//
//		// 現在の集計
//		if($x_count > 0) {
//			continue;
//		}
//		if($dot_count >= 0) {
//			$ans = min($ans, $dot_count);
//		}
//	}
//}
//
//for($j = 0; $j < $w; $j++) {
//	$queue = new SplQueue();
//	$x_count = 0;
//	$dot_count = 0;
//	$o_count = 0;
//	for($i = 0; $i < $h; $i++) {
//		$in_point = $maps[$i][$j];
//		// マークのカウント
//		if ($in_point === 'x') {
//			$x_count++;
//		}
//		if ($in_point === '.') {
//			$dot_count++;
//		}
//		if ($in_point === 'o') {
//			$o_count++;
//		}
//
//		$queue->enqueue($in_point);
//		if ($i + 1 < $k) {
//			continue;
//		}
//
//		if ($i + 1 > $k) {
//			$out_point = $queue->dequeue();
//			// マークのカウント
//			if ($out_point === 'x') {
//				$x_count--;
//			}
//			if ($out_point === '.') {
//				$dot_count--;
//			}
//			if ($out_point === 'o') {
//				$o_count--;
//			}
//		}
//
//		// 現在の集計
//		if ($x_count > 0) {
//			continue;
//		}
//		if ($dot_count >= 0) {
//			$ans = min($ans, $dot_count);
//		}
//	}
//}
//
//if($ans === PHP_INT_MAX) {
//	$ans = -1;
//}
//
//echo $ans . PHP_EOL;
//
//
