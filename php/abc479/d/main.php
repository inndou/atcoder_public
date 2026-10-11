<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $q] = fscanf(STDIN, "%d %d");
$ls = array_map('intval', explode(' ', trim(fgets(STDIN))));
$rs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$graphs = array_fill(0, $n, []);
for($i = 0; $i < $n - 1; $i++) {
    $l = $ls[$i];
    $r = $rs[$i];
    if($i === $n - 1) {
        $graphs[$i][0] = $r;
    } else {
        $graphs[$i][$i + 1] = $r;
    }
    if($i === 0) {
        $graphs[0][$n - 1] = $r;
    } else {
        $graphs[$i][$i - 1] = $r;
    }
}


// 初期値
$queue = new SplPriorityQueue();
$dists= array_fill(0, $n, PHP_INT_MAX);
$visiteds = array_fill(0, $n, false);

$queue->insert(0, 0);
$dists[0] = 0;
for($i = 0; $i < $q; $i++) {
    [$s, $t] = fscanf(STDIN, "%d %d");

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
    }

    if($s < $t) {
        $target = $t - $s;
    } else {
        $target = $n - $s + $t;
    }
    echo $dists[$target] . PHP_EOL;
}
















