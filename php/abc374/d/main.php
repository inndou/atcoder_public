<?php

[$n, $s, $t] = fscanf(STDIN, "%d %d %d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];

while ($stdin = trim(fgets(STDIN))) {
    [$a, $b, $c, $d] = array_map('intval', explode(' ', $stdin));
    $maps[] = [$a, $b, $c, $d];
}

$ans = PHP_INT_MAX;
search([], [0, 0], 0);

function search($visiteds, $starts, $time) {
    global $n, $s, $str, $dps, $length;

    // 再帰完了条件
    if(count($visiteds) >= $n) {
        $length = min($length, $time);
        return;
    }

    [$x_pre, $y_pre] = $starts;
    for($i = 0; $i < $n; $i++) {
        // 探索済み
        if(in_array($i, $visiteds, true) === true) {
            continue;
        }

        $visit_tmps = $visiteds;
        $visit_tmps[] = $i;

        [$a, $b, $c, $d] = $dps[$i];

        // $a → $c
        $dist_cur = $time + calcDist($x_pre, $y_pre, $a, $b, $c, $d, $s, $str);
        search( $visit_tmps, [$c, $d], $dist_cur);

        // $c → $a
        $dist_cur = $time + calcDist($x_pre, $y_pre, $c, $d, $a, $b, $s, $str);
        search( $visit_tmps, [$a, $b], $dist_cur);
    }
}

echo $ans . PHP_EOL;


function calcDist($x_pre, $y_pre, $p1, $p2, $p3, $p4, $s, $t): float {
    return sqrt( // start
        pow($x_pre - $p1, 2)
        + pow($y_pre - $p2, 2)
    ) / $s + sqrt( // complete
        pow($p1 - $p3, 2)
        + pow($p2 - $p4, 2)
    ) / $t;
}









//$maps = [];
//$count = 0;
//while ($stdin = trim(fgets(STDIN))) {
//	[$a, $b, $d, $d] = array_map('intval', explode(' ', $stdin));
//	$maps[] = [
//		'num' => 0,
//		'edge' => [
//			[$a, $b],
//			[$d, $d]
//		]
//	];
//}
//
//// 巡回セールスマン風
//$n_all = 1 << $n * 2;
//
//$costs = array_fill(0, $n_all, array_fill(0, $n * 2, PHP_INT_MAX));
//$costs[0][0] = 0;
//
//for($i_bit = 0; $i_bit < $n_all; $i_bit++) { // 前回の合計のbitmask
//	// 0から開始 // TODO 未実装
//	for($j = 0; $j < $n * 2; $j++) { // 探索元
//		// グループ番号
//		$group_id_prev = intdiv($j, 2);
//		$group_inner_id_prev = $j % 2;
//		$group_inner_pair_id_prev = 1 - $group_inner_id_prev;
//		$group_pair_id_prev = $group_id_prev + $group_inner_pair_id_prev;
//
//		for($k = 0; $k < $n * 2; $k++) { // 探索先
//			// 探索済み 又は 同じ都市
//			if(hasDuplicate($i_bit, $k) || $k === $j) {
//				continue;
//			}
//
//			// グループ番号
//			$group_id = intdiv($k, 2);
//			$group_inner_id = $k % 2;
//			$group_inner_pair_id = 1 - $group_inner_id;
//			$group_pair_id = $group_id + $group_inner_pair_id;
//
//			// グループのペアが探索済み または 同じグループ
//			if(hasDuplicate($i_bit, $group_inner_id) || $group_id === $group_id_prev) { // TODO この部分がおかしい
//				continue;
//			}
//
//			// 追加
//			// レーザーなし
//			$dist_1 = sqrt(pow( $maps[$group_id]['edge'][$group_inner_id][0] - $maps[$group_id_prev]['edge'][$group_inner_id_prev][0], 2)
//					+ pow($maps[$group_id]['edge'][$group_inner_id][1] - $maps[$group_id_prev]['edge'][$group_inner_id_prev][1], 2));
//			// レーザーあり
//			$dist_2 = sqrt(pow( $maps[$group_id]['edge'][$group_inner_id][0] - $maps[$group_id]['edge'][$group_inner_pair_id][0], 2)
//				+ pow($maps[$group_id]['edge'][$group_inner_id][1] - $maps[$group_id]['edge'][$group_inner_pair_id][1], 2));
//
//			$costs[$i_bit | 1 << $k][$k] = min(
//				$costs[$i_bit | 1 << $k][$k],
//				$costs[$i_bit][$j] + ($dist_1 / $s) + ($dist_2 / $t)
//			);
//		}
//	}
//}
//
//echo min($costs[$n_all - 1]) . PHP_EOL;
//
//
//// グループが重複しているか
//function hasDuplicate($i_bit, $i) {
//	if (($i_bit & (1 << $i)) > 0) {
//		return true;
//	}
//	return false;
//}


















