<?php

//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

[$t] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");


for($i = 0; $i < $t; $i++) {
    [$n, $m] = fscanf(STDIN, "%d %d");
    $graphs = array_fill(0, $n, []);
    for($j = 0; $j < $m; $j++) {
        [$u, $v, $c] = fscanf(STDIN, "%d %d %d");
        $u--;$v--;
        $graphs[$u][$v] = $c;
        $graphs[$v][$u] = $c;

        $dist_comps = [];
        for($k = 0; $k < $n; $k++) {

            $queue = new SplPriorityQueue();
            $dists= array_fill(0, $n, PHP_INT_MAX);
            $dist_maxes = [];

            $queue->insert([$k, 0], 0);
            $dists[$k] = 0;
            $dist_maxes[$k] = 0;

            while ($queue->isEmpty() === false) {
                [$node, $pre_dist] = $queue->extract();

                if(isset($dist_comps[$node]) === true) {
                    continue;
                }

                // 隣接する頂点の探索
                foreach ($graphs[$node] as $neighbor_node => $neighbor_dist) {
                    // 距離の比較
                    if ($pre_dist < $neighbor_dist) {
                        continue;
                    }

                    // 未探索
                    $dists[$neighbor_node] = $dists[$node] + $neighbor_dist;
                    if(isset($dist_maxes[$neighbor_node]) === true) {
                        $dist_maxes[$neighbor_node] = max($dist_maxes[$neighbor_node], $dists[$neighbor_node]);
                    } else {
                        $dist_maxes[$neighbor_node] = $dists[$neighbor_node];
                    }
                    $queue->insert($neighbor_node, -$dists[$neighbor_node]);
                }
            }

            $ans = max($dists);
        }

    }
}
