<?php

[$n, $m] = fscanf(STDIN, "%d %d");

$graphs = array_fill(0, $n, []);
for ($i = 0; $i < $m; $i++) {
    [$a, $b] = array_map('intval', explode(' ', fgets(STDIN)));
    $a--; $b--;
    $graphs[$a][] = $b;
}

$queue = new SplQueue();
$queue->enqueue(0);
$dists = array_fill(0, $n, PHP_INT_MAX);
$dists[0] = 0;

while ($queue->isEmpty() === false) {
    $node = $queue->dequeue();
    $dist = $dists[$node];

    foreach ($graphs[$node] as $neighbor_node) {
        if($neighbor_node === 0) {
            echo $dist + 1 . PHP_EOL;
            exit;
        }

        // 探索済み
        if ($dists[$neighbor_node] !== PHP_INT_MAX ) {
            continue;
        }

        $dists[$neighbor_node] = $dist + 1;
        $queue->enqueue($neighbor_node);
    }
}

echo -1 . PHP_EOL;


// TODO 20250725 ok 閉路かどうかの判断基準


////[$n, $m] = fscanf(STDIN, "%d %d");
////$as = explode(' ', trim(fgets(STDIN)));
//$graph = [];
//while ($stdin = trim(fgets(STDIN))) {
//	[$a, $b] = array_map('intval', explode(' ', $stdin));
//	$graph[$a][] = $b;
//}
//
//for($i = 1; $i <= $n; $i++) {
//	if(isset($graph[$i]) === false) {
//		$graph[$i] = [];
//	}
//}
//
//
//
//// 初期値
//$queue = new SplQueue();
//$distances= array_fill(1, $n + 1, -1);
//
//$queue->enqueue(1);
//$distances[1] = 0;
//
//// 探索
//while ($queue->isEmpty() === false) {
//	$node = $queue->dequeue();
//
//	// 隣接する頂点の探索
//	foreach ($graph[$node] as $neighbor_node) {
//		// 1に戻った
//		if ($neighbor_node === 1) {
//			echo $distances[$node] + 1 . PHP_EOL;
//			exit;
//		}
//
//		// 探索済み
//		if ($distances[$neighbor_node] !== -1) {
//			continue;
//		}
//
//		// 未探索
//		$queue->enqueue($neighbor_node);
//		$distances[$neighbor_node] = $distances[$node] + 1;
//		// cf. 1だけ深くする
//    }
//}
//
//echo -1 . PHP_EOL;
//
//
