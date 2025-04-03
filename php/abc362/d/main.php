<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
$as = explode(' ', trim(fgets(STDIN)));
$uvbs = [];
while ($stdin = trim(fgets(STDIN))) {
	$uvbs[] = explode(' ', $stdin);
}

// 辺に重みを集中
$maps = [];
foreach ($uvbs as $uvb) {
	[$u, $v, $b] = $uvb;
	$maps[$u - 1][$v - 1] = $b + $as[$v - 1];
	$maps[$v - 1][$u - 1] = $b + $as[$u - 1];
}


$distances = dijkstra($maps, 0);

$anss = [];
foreach ($distances as $key => $distance) {
	if($key == 0) {
		continue;
	}
	$anss[] = $distance + $as[0];
}

echo implode(' ', $anss) . PHP_EOL;

function dijkstra($graph, $start_node) {
	// 初期値
	$queue = new SplPriorityQueue();
	$distances= array_fill(0, count($graph), -1);

	$queue->insert($start_node, 0);
	$distances[$start_node] = 0;

	// 探索
	while ($queue->isEmpty() === false) {
		$node = $queue->extract();

		// 探索済み
		if(isset($done[$node])) {
			continue;
		}
		$done[$node] = true;

		// 隣接する頂点の探索
		foreach ($graph[$node] as $neighbor_node => $cost) {
			// コストの比較
			if ($distances[$neighbor_node] !== -1 && $distances[$neighbor_node] < $distances[$node] + $cost) {
				continue;
			}

			// 未探索
//			cf. マイナスでいれる
            $distances[$neighbor_node] = $distances[$node] + $cost;
//            cf. $costだけ深くする
            $queue->insert($neighbor_node, -$distances[$neighbor_node]);
        }
	}

	return $distances;
}





























