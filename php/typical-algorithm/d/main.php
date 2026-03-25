<?php

[$n, $m] = fscanf(STDIN, "%d %d");

$graphs = array_fill(0, $n, []);
for($i = 0; $i < $m; $i++) {
    $stdin = trim(fgets(STDIN));
	[$u, $v, $c] = array_map('intval', explode(' ', $stdin));
    $graphs[$u][$v] = $c;
}

$start_node = 0;
// 初期値
$dists = array_fill(0, $n, PHP_INT_MAX);
$dists[$start_node] = 0;

// 探索
while (true) {
    // 更新が起こったかどうかを記録する変数
    $update = false;

    // すべての頂点の探索
    for ($node = 0; $node < $n; $node++) {
        // 未探索の場合、スキップする(順番はランダム)
        if ($dists[$node] === PHP_INT_MAX) {
            continue;
        }

        foreach ($graphs[$node] as $neighbor_node => $neighbor_dist) {
            // コストの比較
            if ($dists[$neighbor_node] <= $dists[$node] + $neighbor_dist) {
                continue;
            }

            // 未探索(ではない)
            $dists[$neighbor_node] = $dists[$node] + $neighbor_dist;
            $update = true;
        }
    }

    // 更新が一度も起きなかった場合、終了する
    if ($update === false) {
        break;
    }
}

echo $dists[$n - 1] . PHP_EOL;


//// ベルマンフォード法
//function bellmanFord($graph, $start_node, $n) {
//    // 初期値
//    $distances = array_fill(0, $n, PHP_INT_MAX);
//
//    $distances[$start_node] = 0;
//
//    // 探索
//    while (true) {
//
//        // 更新が起こったかどうかを記録する変数
//        $update = false;
//
//        // すべての頂点の探索
//        for ($node = 0; $node < $n; $node++) {
//            // まだ未走査の頂点はスキップする(順番はランダム)
//            if ($distances[$node] === PHP_INT_MAX) {
//                continue;
//            }
//
//            // 隣接する頂点の探索
//            foreach ($graph[$node] as $neighbor_node => $cost) {
//                // コストの比較
//                if ($distances[$neighbor_node] <= $distances[$node] + $cost) {
//                    continue;
//                }
//
//                $distances[$neighbor_node] = $distances[$node] + $cost;
//                $update = true;
//            }
//        }
//
//        // 更新が一度も起きなかった場合、終了する
//        if ($update === false) {
//            break;
//        }
//    }
//
//    return $distances;
//}
//
//
//
//
//
//
//
//
//
//
//
//
////$uvc = [];
////while ($stdin = trim(fgets(STDIN))) {
////	$uvc[] = explode(' ', $stdin);
////}
////
////$maps = [];
////foreach ($uvc as $key => $uvc_values) {
////	$maps[$uvc_values[0]][$uvc_values[1]] = $uvc_values[2];
////}
////
////
////
////$dists = [];
////$queue = new SplPriorityQueue();
////
////$queue->insert(0, 0);
////$dists[0] = 0;
////
////$done = [];
////while ($queue->isEmpty() === false) {
////	$node = $queue->extract();
////	if(isset($done[$node])) {
////		continue;
////	}
////
////	foreach($maps[$node] as $to => $cost) {
////		if(isset($dists[$to]) === true && $dists[$to] < $dists[$node] + $cost) {
////			continue;
////		}
////
////		$dists[$to] = $dists[$node] + $cost;
////		$queue->insert($to, -$dists[$to]);
////	}
////
////	$done[$node] = true;
////}
////
////echo $dists[$n - 1] . PHP_EOL;
////
////
