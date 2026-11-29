<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m, $y] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$graphs = array_fill(0, $n, []);
for($i = 0; $i < $m; $i++) {
    [$u, $v, $t] = fscanf(STDIN, "%d %d %d");
    $u--;
    $v--;
    $graphs[$u][$v] = $t;
    $graphs[$v][$u] = $t;
}

$xs = array_map('intval', explode(' ', trim(fgets(STDIN))));
asort($xs);

$start_node = 0;

// 初期値
$queue = new SplPriorityQueue();
$dists= array_fill(0, $n, PHP_INT_MAX);
$visiteds = array_fill(0, $n, false);

$queue->insert($start_node, 0);
$dists[$start_node] = 0;

// 探索
while ($queue->isEmpty() === false) {
    $node = $queue->extract();

    // 探索済み
    if($visiteds[$node] === true) {
        continue;
    }
    $visiteds[$node] = true;

    // 隣接する頂点の探索
    foreach ($graphs[$node] as $neighbor_node => $neighbor_dist) {
        // 距離の比較
        if ($dists[$neighbor_node] <= $dists[$node] + $neighbor_dist) {
            continue;
        }

        // 未探索
        $dists[$neighbor_node] = $dists[$node] + $neighbor_dist;
        $queue->insert($neighbor_node, -$dists[$neighbor_node]);
    }
    foreach ($xs as $neighbor_node => $neighbor_dist) {
        $neighbor_dist = $xs[$node] + $neighbor_dist + $y;
        // 距離の比較
        if ($dists[$neighbor_node] <= $dists[$node] + $neighbor_dist) {
            continue;
        }

        // 未探索
        $dists[$neighbor_node] = $dists[$node] + $neighbor_dist;
        $queue->insert($neighbor_node, -$dists[$neighbor_node]);
    }
    unset($xs[$node]);
}

//print_r(array_slice($dists, 1));
echo implode(' ', array_slice($dists, 1)) . PHP_EOL;
