<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
$graphs = array_fill(0, $n, []);
while ($stdin = trim(fgets(STDIN))) {
	[$u, $v, $b] = array_map('intval', explode(' ', $stdin));
    $u--;
    $v--;
    $graphs[$u][$v] = $b;
    $graphs[$v][$u] = $b;
}

$queue = new SplPriorityQueue();
$queue->insert([0, $as[0]], -$as[0]);
$dists = array_fill(0, $n, PHP_INT_MAX);
$dists[0] = $as[0];
$visiteds = array_fill(0, $n, false);

while ($queue->isEmpty() === false) {
    [$node, $dist] = $queue->extract();

    if($visiteds[$node] === true) {
        continue;
    }
    $visiteds[$node] = true;

    foreach ($graphs[$node] as $neighbour_node => $neighbour_dist) {
        if($neighbour_node === 3) {
            $hoge = '';
        }
        // 距離
        if($dists[$neighbour_node] < $dist + $neighbour_dist + $as[$neighbour_node]) { // TODO 練る
            continue;
        }

        $dists[$neighbour_node] = $dist + $neighbour_dist + $as[$neighbour_node];
        $queue->insert([$neighbour_node, $dists[$neighbour_node]], -$dists[$neighbour_node]);
    }
}

unset($dists[0]);
echo implode(' ', $dists) . PHP_EOL;














// TODO 20250724 retry 考察に時間が掛かっている(初回の解き方もok)
















//// 辺に重みを集中
//$maps = [];
//foreach ($uvbs as $uvb) {
//	[$u, $v, $b] = $uvb;
//	$maps[$u - 1][$v - 1] = $b + $as[$v - 1];
//	$maps[$v - 1][$u - 1] = $b + $as[$u - 1];
//}
//
//
//$distances = dijkstra($maps, 0);
//
//$anss = [];
//foreach ($distances as $key => $distance) {
//	if($key == 0) {
//		continue;
//	}
//	$anss[] = $distance + $as[0];
//}
//
//echo implode(' ', $anss) . PHP_EOL;
//
//function dijkstra($graph, $start_node) {
//	// 初期値
//	$queue = new SplPriorityQueue();
//	$distances= array_fill(0, count($graph), -1);
//
//	$queue->insert($start_node, 0);
//	$distances[$start_node] = 0;
//
//	// 探索
//	while ($queue->isEmpty() === false) {
//		$node = $queue->extract();
//
//		// 探索済み
//		if(isset($done[$node])) {
//			continue;
//		}
//		$done[$node] = true;
//
//		// 隣接する頂点の探索
//		foreach ($graph[$node] as $neighbor_node => $cost) {
//			// コストの比較
//			if ($distances[$neighbor_node] !== -1 && $distances[$neighbor_node] < $distances[$node] + $cost) {
//				continue;
//			}
//
//			// 未探索
////			cf. マイナスでいれる
//            $distances[$neighbor_node] = $distances[$node] + $cost;
////            cf. $costだけ深くする
//            $queue->insert($neighbor_node, -$distances[$neighbor_node]);
//        }
//	}
//
//	return $distances;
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
//
//
//
//
//
