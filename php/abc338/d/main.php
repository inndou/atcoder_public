<?php


[$n, $m] = fscanf(STDIN, "%d %d");
$xs = array_map('intval', explode(' ', trim(fgets(STDIN))));

$imos = array_fill(0, $n * 2 + 1, 0);
$imos_nums = array_fill(0, $n * 2 + 1, 0);
$short_dist_sum = 0;
for($i = 1; $i < $m; $i++) {
    $x0 = $xs[$i - 1] - 1;
    $x1 = $xs[$i] - 1;
    if($x1 < $x0) [$x0, $x1] = [$x1, $x0]; // $x0が小

    $dist = $x1 - $x0;
    if($dist > intdiv($n, 2)) { // 短い区間のみを選択
        $tmp = $x0;
        $x0 = $x1;
        $x1 = $tmp + $n;
    }

//    echo $x0 . ':' . $x1 . PHP_EOL;
    $imos[$x0] += $x1 - $x0;
    $imos[$x1] -= $x1 - $x0;
    $imos_nums[$x0] += 1;
    $imos_nums[$x1] -= 1;
    $short_dist_sum += $x1 - $x0;
}
//print_r($imos);
//echo $short_dist_sum . PHP_EOL;

$cum_fulls = array_fill(0, $n * 2 * 1, 0);
$cum_num_fulls = array_fill(0, $n * 2 * 1, 0);
for ($i = 0; $i < $n * 2 + 1; $i++) {
    if($i === 0) {
        $cum_fulls[0] = $imos[0];
        $cum_num_fulls[0] = $imos_nums[0];
    } else {
        $cum_fulls[$i] = $cum_fulls[($i - 1)] + $imos[$i];
        $cum_num_fulls[$i] = $cum_num_fulls[($i - 1)] + $imos_nums[$i];
    }
}

//print_r($cum_fulls);

$cums = array_fill(0, $n, 0);
$cum_nums = array_fill(0, $n, 0);
for ($i = 0; $i < $n * 2 + 1; $i++) {
    $cums[$i % $n] += $cum_fulls[$i];
    $cum_nums[$i % $n] += $cum_num_fulls[$i];
}

//print_r($cums);
$ans = PHP_INT_MAX;
for($i = 0; $i < $n; $i++) {
    $ans = min($ans, $short_dist_sum + $n * $cum_nums[$i] - $cums[$i] * 2);
}
echo $ans . PHP_EOL;

//$harf_dist = intdiv($n, 2);
////$imos = array_fill(0, $n + 1, 0);
//$imos = array_fill(0, $n + 1, 0);
//for($i = 0; $i < $m - 1; $i++) {
//    $dist = $xs[$i + 1] - $xs[$i];
//    if($dist === $harf_dist) continue; // 等しい場合はスキップ
//    if($dist < 0) { // 4パターンの場合分けでimos
//        if (-$dist > $harf_dist) { // 端っこ
//            if($xs[$i + 1] - 1 === 0) {
//                $imos[$xs[$n] - 1]--;
//            } else {
//                $imos[$xs[$i + 1] - 1]--;
//            }
//            $imos[$xs[$i] - 1]++;
//        } else { // そのまま
//            $imos[$xs[$i + 1] - 1]++;
//            $imos[$xs[$i] - 1]--;
//        }
//    } else {
//        if ($dist > $harf_dist) { // 端っこ
//            if($xs[$i] - 1 === 0) {
//                $imos[$n]--;
//            }  else {
//                $imos[$xs[$i] - 1]--;
//            }
//            $imos[$xs[$i + 1] - 1]++;
//        } else { // そのまま
//            $imos[$xs[$i] - 1]++;
//            $imos[$xs[$i + 1] - 1]--;
//        }
//    }
//}
//
//$cums = array_fill(0, $n + 1, 0);
//for($i = 1; $i < $n; $i++) {
//    $cums[$i] = $cums[$i - 1] + $imos[$i];
//}
//
//var_dump($cums);
//
//
//
////$weights = array_fill(0, $n, 0);
////$x_prev = $xs[0];
////for($i = 1; $i < $m; $i++) { // クエリ
////	$x = $xs[$i];
////	$diff = abs($x - $x_prev);
////	$x_start = min($x, $x_prev);
////	$x_end = max($x, $x_prev);
////	// 等しい場合はスキップ
////	if($diff > intdiv($n, 2)) { // ループしないで半分より多い場合
////		for($j = 0; $j < $n; $j++) {
////			if($x_start <= $j && $j < $x_end) { // ループしない側
////			} else { // ループする側
////				$weights[$j] = $n - $diff;
////			}
////		}
////	} else if($diff < intdiv($n, 2)) {
////		for($j = 0; $j < $n; $j++) { // ループしないで半分より少ない場合
////			if($x_start <= $j && $j < $x_end) { // ループしない側
////				$weights[$j] = $diff;
////			} else { // ループする側
////			}
////		}
////	}
////	$x_prev = $x;
////}
////
////$queue = new SplPriorityQueue();
////foreach ($weights as $key => $weight) {
////	$queue->insert($key, $weight);
////}
////$way_stop = $queue->top() + 1; // 問題的には+1
////
////$x_prev = $xs[0];
////$ans = 0;
////for($i = 1; $i < $m; $i++) { // クエリ
////	$x = $xs[$i];
////	$diff = abs($x - $x_prev);
////	$x_start = min($x, $x_prev);
////	$x_end = max($x, $x_prev);
////	if($x_start <= $way_stop && $way_stop < $x_end) {
////		$ans += $n - $diff;
////	} else {
////		$ans += $diff;
////	}
////
////	$x_prev = $x;
////}
////
////echo $ans . PHP_EOL;
//

// TODO 20250913 周囲が5の場合、2 2 2 3 3 みたいにスコアする。swapして上で切り取っての処理 + 残りの部分の処理 で安定してimoso
// TODO 20251210 コストの追加は n * min_num - min_dist * 2 これを基準に選択する
//   - そもそもimosの構築からn * min_num - min_dist * 2 にすることでシンプルになる

