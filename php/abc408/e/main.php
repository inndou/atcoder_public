<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$graphs = [];
while ($stdin = trim(fgets(STDIN))) {
	[$u, $v, $w] = array_map('intval', explode(' ', $stdin));
    $u--;
    $v--;
    $graphs[$u][] = [$v, $w];
    $graphs[$v][] = [$u, $w];
}

$ans_min = PHP_INT_MAX;
$paths[0] = true;
dfs(0, 0, $paths);

function dfs(int $node, int $dist, array $paths): void {
    global $graphs, $n, $ans_min;

    // 再帰完了条件
    if($node === $n - 1) {
        $ans_min = min($ans_min, $dist);
        return;
    }

    foreach ($graphs[$node] as $neighbors) {
        [$neighbor_node, $neighbor_dist] = $neighbors;
        // 再帰完了条件
        if(isset($paths[$neighbor_node]) === true) {
            continue;
        }
        $path_tmps = $paths;
        $path_tmps[$neighbor_node] = true;
//        if (($dist | $neighbor_dist) == $dist) { // $distで評価しつくされている
//            continue;
//        }
        dfs($neighbor_node, $dist | $neighbor_dist, $path_tmps);
    }
}

echo $ans_min . PHP_EOL;

//// 初期値
//$start_node = 0;
//
//$queue = new SplPriorityQueue();
//$dists= array_fill(0, $n, '');
//$visiteds = array_fill(0, $n, false);
//
//$queue->insert($start_node, 0);
//$dists[$start_node] = '';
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












