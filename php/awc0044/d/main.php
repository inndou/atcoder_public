<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m, $k] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$uvws = [];
for($i = 0; $i < $m; $i++) {
    [$u, $v, $w] = fscanf(STDIN, "%d %d %d");
    $u--; $v--;
    $uvws[$i] = [$u, $v, $w];
}

$cs = array_map('intval', explode(' ', trim(fgets(STDIN))));
$c_set = array_flip($cs);

$graphs = array_fill(0, $n, []);
foreach($uvws as $i => [$u, $v, $w]) {
    if(isset($c_set[$i + 1]) === true) {
        $time = $w * 2;
    } else {
        $time = $w;
    }
    if(isset($graphs[$u][$v]) === true) {
        $graphs[$u][$v] = min($graphs[$u][$v], $time);
        $graphs[$v][$u] = min($graphs[$v][$u], $time);
    } else {
        $graphs[$u][$v] = $time;
        $graphs[$v][$u] = $time;
    }
}

$start_node = 0;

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
}

if($dists[$n - 1] === PHP_INT_MAX) {
    echo -1 . PHP_EOL;
    exit;
}
echo $dists[$n - 1] . PHP_EOL;



