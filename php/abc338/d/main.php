<?php


[$n, $m] = fscanf(STDIN, "%d %d");
$xs = explode(' ', trim(fgets(STDIN)));

$harf_dist = intdiv($n, 2);
//$imos = array_fill(0, $n + 1, 0);
$imos = array_fill(0, $n + 1, 0);
for($i = 0; $i < $m - 1; $i++) {
    $dist = $xs[$i + 1] - $xs[$i];
    if($dist === $harf_dist) continue; // 等しい場合はスキップ
    if($dist < 0) { // 4パターンの場合分けでimos
        if (-$dist > $harf_dist) { // 端っこ
            if($xs[$i + 1] - 1 === 0) {
                $imos[$xs[$n] - 1]--;
            } else {
                $imos[$xs[$i + 1] - 1]--;
            }
            $imos[$xs[$i] - 1]++;
        } else { // そのまま
            $imos[$xs[$i + 1] - 1]++;
            $imos[$xs[$i] - 1]--;
        }
    } else {
        if ($dist > $harf_dist) { // 端っこ
            if($xs[$i] - 1 === 0) {
                $imos[$n]--;
            }  else {
                $imos[$xs[$i] - 1]--;
            }
            $imos[$xs[$i + 1] - 1]++;
        } else { // そのまま
            $imos[$xs[$i] - 1]++;
            $imos[$xs[$i + 1] - 1]--;
        }
    }
}

$cums = array_fill(0, $n + 1, 0);
for($i = 1; $i < $n; $i++) {
    $cums[$i] = $cums[$i - 1] + $imos[$i];
}

var_dump($cums);



//$weights = array_fill(0, $n, 0);
//$x_prev = $xs[0];
//for($i = 1; $i < $m; $i++) { // クエリ
//	$x = $xs[$i];
//	$diff = abs($x - $x_prev);
//	$x_start = min($x, $x_prev);
//	$x_end = max($x, $x_prev);
//	// 等しい場合はスキップ
//	if($diff > intdiv($n, 2)) { // ループしないで半分より多い場合
//		for($j = 0; $j < $n; $j++) {
//			if($x_start <= $j && $j < $x_end) { // ループしない側
//			} else { // ループする側
//				$weights[$j] = $n - $diff;
//			}
//		}
//	} else if($diff < intdiv($n, 2)) {
//		for($j = 0; $j < $n; $j++) { // ループしないで半分より少ない場合
//			if($x_start <= $j && $j < $x_end) { // ループしない側
//				$weights[$j] = $diff;
//			} else { // ループする側
//			}
//		}
//	}
//	$x_prev = $x;
//}
//
//$queue = new SplPriorityQueue();
//foreach ($weights as $key => $weight) {
//	$queue->insert($key, $weight);
//}
//$way_stop = $queue->top() + 1; // 問題的には+1
//
//$x_prev = $xs[0];
//$ans = 0;
//for($i = 1; $i < $m; $i++) { // クエリ
//	$x = $xs[$i];
//	$diff = abs($x - $x_prev);
//	$x_start = min($x, $x_prev);
//	$x_end = max($x, $x_prev);
//	if($x_start <= $way_stop && $way_stop < $x_end) {
//		$ans += $n - $diff;
//	} else {
//		$ans += $diff;
//	}
//
//	$x_prev = $x;
//}
//
//echo $ans . PHP_EOL;


// TODO 20250913 周囲が5の場合、2 2 2 3 3 みたいにスコアする。swapして上で切り取っての処理 + 残りの部分の処理 で安定してimoso
// TODO 20251210 コストの追加は n * min_num - min_dist * 2 これを基準に選択する

