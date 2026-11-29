<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m, $s, $t] = fscanf(STDIN, "%d %d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$s--;
$t--;
$graphs = array_fill(0, $n, []);
for($i = 0; $i < $m; $i++) {
    [$a, $b] = fscanf(STDIN, "%d %d");
    $a--;
    $b--;
    $graphs[$a][] = $b;
}

for($i = 0; $i < $n; $i++) {
    sort($graphs[$i]);
}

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
    foreach ($graphs[$node] as $key => $neighbor_node) {
        if($key === 0) {
            $neighbor_dist = 0;
        } else {
            $neighbor_dist = 1;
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

//print_r($dists);
if($dists[$t] === PHP_INT_MAX) {
    echo -1 . PHP_EOL;
} else {
    echo $dists[$t] . PHP_EOL;
}

