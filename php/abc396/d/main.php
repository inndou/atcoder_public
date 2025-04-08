<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
$graphs = [];
while ($stdin = trim(fgets(STDIN))) {
	[$v, $u, $w] = explode(' ', $stdin);
    $v--;
    $u--;
    $graphs[$v][$u] = $w;
    $graphs[$u][$v] = $w;
}

$ans = PHP_INT_MAX;
$visiteds = array_fill(0, $n, false);
dfs(0, 0, $visiteds);
echo $ans . PHP_EOL;

function dfs(int $node, $dist, &$visiteds) {
    global $n, $graphs, $length;

    // 再帰完了条件
    if($node === $n - 1) {
        $length = min($length, $dist);
        return;
    }

    foreach ($graphs[$node] as $neighbor_node => $neighbor_dist) {
        if($visiteds[$node] === true) {
            return;
        }
        $visiteds[$node] = true;
        $tmp = $dist ^ $neighbor_dist;
        dfs($neighbor_node, $tmp, $visiteds);
        $visiteds[$node] = false;
    }
}


//$queue = new SplQueue();
//$queue->enqueue([0, 0]);
//$visiteds = array_fill(0, $n, false);
//$visiteds[0] = true;
//
//while ($queue->isEmpty() === false) {
//    [$node, $dist] = $queue->dequeue();
//
//    foreach ($graphs[$node] as $neighbor_node => $neighbor_dist) {
//        // 探索済み
//        if($visiteds[$neighbor_node] !== -1) {
//            continue;
//        }
//
//        $dists[$neighbor_node] = $dists[$node] + 1;
//        $queue->enqueue($neighbor_node);
//    }
//}


//// 頂点が存在しない場合は空の配列
//$start_node = 0;
//$gaol_node = $n - 1;
//
//// 初期値
//$queue = new SplPriorityQueue();
//$dists= array_fill(0, $n, PHP_INT_MAX);
//$visiteds = array_fill(0, $n, false);
//
//$queue->insert($start_node, 0);
//$dists[$start_node] = 0;
//
//// 探索
//while ($queue->isEmpty() === false) {
//    $node = $queue->extract();
//
//    // 探索済み
//    if($visiteds[$node] === true) {
//        continue;
//    }
//    $visiteds[$node] = true;
//
//    // 隣接する頂点の探索
//    foreach ($graphs[$node] as $neighbor_node => $neighbor_dist) {
//        // コストの比較
//        if ($dists[$neighbor_node] <= $dists[$node] + $neighbor_dist) {
//            continue;
//        }
//
//        // 未探索
//        $dists[$neighbor_node] = $dists[$node] + $neighbor_dist;
//        $queue->insert($neighbor_node, -$dists[$neighbor_node]);
//    }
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
