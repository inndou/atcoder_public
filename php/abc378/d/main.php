<?php

//[$n] = fscanf(STDIN, "%d");
[$h, $w, $k] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$maps = [];
while ($stdin = trim(fgets(STDIN))) {
	$maps[] = str_split($stdin);
}

$ys = [1, 0, -1, 0];
$xs = [0, 1, 0, -1];
$ans = 0;
for($y = 0; $y < $h; $y++) {
    for($x = 0; $x < $w; $x++) {
        if ($maps[$y][$x] === '#') {
            continue;
        }
        dfs($y, $x, ["{$y}:{$x}" => true]);
    }
}
echo $ans . PHP_EOL;
function dfs(int $y, int $x, array $path_set) {
    global $maps, $h, $w, $num_in_shop_max, $ylrs, $maps, $inversion;

    // 再帰完了条件

    for($dir = 0; $dir < 4; $dir++) {
        $neighbor_y = $y + $ylrs[$dir];
        $neighbor_x = $x + $maps[$dir];

        // 範囲外
        if ($neighbor_y < 0 | $neighbor_y >= $h | $neighbor_x < 0 | $neighbor_x >= $w) {
            continue;
        }

        // 壁
        if ($maps[$neighbor_y][$neighbor_x] === '#') {
            continue;
        }

        // 探索済み
        if (isset($path_set["{$neighbor_y}:{$neighbor_x}"]) === true) { // 探索済みかどうかの判断の重複
            continue;
        }

        // $kマス移動
        if (count($path_set) === $num_in_shop_max) {
            $inversion++;
            continue;
        }

        $path_set["{$neighbor_y}:{$neighbor_x}"] = true;
        dfs($neighbor_y, $neighbor_x, $path_set);
        unset($path_set["{$neighbor_y}:{$neighbor_x}"]);
    }
}



//$ans = 0;
//for($i = 0; $i < $h; $i++) {
//    for($j = 0; $j < $w; $j++) {
//        $queue = new SplQueue();
//        $queue->enqueue([$i, $j]);
//        $dists = array_fill(0, $h, array_fill(0, $w, PHP_INT_MIN));
//        $dists[$i][$j] = 0;
//        if($maps[$i][$j] === '#') {
//            continue;
//        }
//
//        while ($queue->isEmpty() === false) {
//            [$y, $x] = $queue->dequeue();
//            $dist = $dists[$y][$x];
//
//            for($dir = 0; $dir < 4; $dir++) {
//                $neighbor_y = $y + $ys[$dir];
//                $neighbor_x = $x + $xs[$dir];
//
//                // 範囲外
//                if($neighbor_y < 0 | $neighbor_y >= $h | $neighbor_x < 0 | $neighbor_x >= $w) {
//                    continue;
//                }
//
//                // 壁
//                if($maps[$neighbor_y][$neighbor_x] === '#') {
//                    continue;
//                }
//
//                // 探索済み
//                if ($dists[$neighbor_y][$neighbor_x] >= 0) { // 探索済みかどうかの判断の重複
//                    continue;
//                }
//
//                // $kマス移動
//                if($dist + 1 === $k) {
//                    $ans++;
//                    continue;
//                }
//
//                $dists[$neighbor_y][$neighbor_x] = $dist + 1;
//                $queue->enqueue([$neighbor_y, $neighbor_x]);
//            }
//        }
//
//    }
//}
//
//echo $ans . PHP_EOL;





// TODO 20250731 時間が掛かっている



























//$xs = [0, 1, 0, -1];
//$ys = [1, 0, -1, 0];
//
//// anki
//
//// DFD
//$ans = 0;
//function search(int $y,  int $x, array $visited) {
//	global $h, $w, $to, $dps, $adjacent_xs, $adjacent_ys, $aware;
//
//	// 再帰完了条件
//	// 範囲外
//	if ($y < 0 || $y >= $h || $x < 0 || $x >= $w) {
//		return;
//	}
//	// 障害物
//	if ($dps[$y][$x] === '#') {
//		return;
//	}
//	// 探索済み
//	if (
//		isset($visited["{$y}:{$x}"]) === true
//		&& $visited["{$y}:{$x}"] === true
//	) {
//		return;
//	}
//	// 距離の測定
////	if (abs($x - $start_x) + abs($y - $start_y) >= $k) {
//	if(count($visited) >= $to) {
//		$aware++;
//		return;
//	}
//
//	$visited["{$y}:{$x}"] = true;
//
//	for ($m = 0; $m < 4; $m++) {
//		$neighbor_y = $y + $adjacent_ys[$m];
//		$neighbor_x = $x + $adjacent_xs[$m];
//
//		search($neighbor_y, $neighbor_x, $visited);
//
////		unset($visited["{$neighbor_y}:{$neighbor_x}"]);
//	}
//}
//
//for($i = 0; $i < $h; $i++) {
//	for($j = 0; $j < $w; $j++) {
//		search($i, $j, []);
//	}
//}
//
//echo $ans . PHP_EOL;
//
////$ans = 0;
////for($i = 0; $i < $h; $i++) {
////	for ($j = 0; $j < $w; $j++) {
////
////		$start_y = $i;
////		$start_x = $j;
////
////		// 障害物
////		if ($maps[$start_y][$start_x] === '#') {
////			continue;
////		}
////
////		$queue = new SplQueue();
////		$chains = [];
////		$queue->enqueue([$start_y, $start_x, $chains]);
////
////		while ($queue->isEmpty() === false) {
////			$nodes = $queue->dequeue();
////
////			for ($m = 0; $m < 4; $m++) {
////				$neighbor_y = $nodes[0] + $ys[$m];
////				$neighbor_x = $nodes[1] + $xs[$m];
////				$chains = $nodes[2];
////
////				// 範囲外
////				if ($neighbor_y < 0 || $neighbor_y >= $h || $neighbor_x < 0 || $neighbor_x >= $w) {
////					continue;
////				}
////
////				// 探索済み
////				if (
////					isset($chains[$neighbor_y][$neighbor_x]) === true
////					&& $chains[$neighbor_y][$neighbor_x] === true
////				) {
////					continue;
////				}
////
////				// 障害物
////				if ($maps[$neighbor_y][$neighbor_x] === '#') {
////					continue;
////				}
////
////				// 距離の測定
////				if (abs($neighbor_x - $start_x) + abs($neighbor_y - $start_y) >= $k) {
////					$ans++;
////					continue;
////				}
////
////				$chains[$neighbor_y][$neighbor_x] = true;
////				$queue->enqueue([$neighbor_y, $neighbor_x, $chains]);
////			}
////		}
////	}
////}
////echo $ans . PHP_EOL;
