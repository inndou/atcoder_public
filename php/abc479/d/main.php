<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $q] = fscanf(STDIN, "%d %d");
$ls = array_map('intval', explode(' ', trim(fgets(STDIN))));
$rs = array_map('intval', explode(' ', trim(fgets(STDIN))));

for($i = 0; $i < $q; $i++) {
    [$s, $t] = fscanf(STDIN, "%d %d");
    $s--;
    $t--;

    // 初期値
    $queue = new SplPriorityQueue();
    $dists= array_fill(0, $n, PHP_INT_MAX);
    $visiteds = array_fill(0, $n, false);

    $queue->insert($s, 0);
    $dists[$s] = 0;

    // 探索
    while ($queue->isEmpty() === false) {
        $node = $queue->extract();

        // 探索済み
        if($visiteds[$node] === true) {
            continue;
        }
        $visiteds[$node] = true;

        // 隣接する頂点の探索
        for($neighbor_node = 0; $neighbor_node < $n; $neighbor_node++) {
            if($neighbor_node === $node) continue;

            if($neighbor_node > $node) {
                $neighbor_dist = $rs[$node];
            }  else {
                $neighbor_dist = $ls[$node - 1];
            }

            // 距離の比較
            if ($dists[$neighbor_node] <= $dists[$node] + $neighbor_dist) {
                continue;
            }

            // 未探索
            $dists[$neighbor_node] = $dists[$node] + $neighbor_dist;
            $queue->insert($neighbor_node, -$dists[$neighbor_node]);
        }
    }

    echo $dists[$t] . PHP_EOL;
}
















