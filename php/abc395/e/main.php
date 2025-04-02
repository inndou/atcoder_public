<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m, $x] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$maps = [];
while ($stdin = trim(fgets(STDIN))) {
	[$u, $v] = array_map('intval', explode(' ', $stdin));
    $u--;
    $v--;

    $maps[$u][$v] = true;
    $maps[$v][$u] = false;
}

$visiteds[true] = array_fill(0, $n, false);
$visiteds[false] = array_fill(0, $n, false);

$queue = new SplPriorityQueue();
$queue->insert([0, true], 0);

$dists[true] = array_fill(0, $n, PHP_INT_MAX);
$dists[false] = array_fill(0, $n, PHP_INT_MAX);
$dists[true][0] = 0;

# 逆にマーク・入れ替えるときにx
// 探索
while ($queue->isEmpty() === false) {
    [$node, $is_follow] = $queue->extract();
    $dist = $dists[$is_follow][$node];

    // 探索済み
    if($visiteds[$is_follow][$node] === true) {
        continue;
    }
    $visiteds[$is_follow][$node] = true;

    // 隣接する頂点の探索
    foreach ($maps[$node] as $neighbor_node => $neighbor_is_follow) {
        // 順方向の場合
        if($is_follow === $neighbor_is_follow) {
            // コストの比較
            // 変更なし
            if ($dists[$neighbor_is_follow][$neighbor_node] > $dists[$is_follow][$node] + 1) {
                $dists[$neighbor_is_follow][$neighbor_node] = $dists[$is_follow][$node] + 1;
                $queue->insert([$neighbor_node, $neighbor_is_follow] , -$dists[$neighbor_is_follow][$neighbor_node]);
            }
        } else { // 逆方向の場合
            // コストの比較
            // 変更なし
            if ($dists[!$is_follow][$neighbor_node] > $dists[$is_follow][$node] + $x + 1) {
                $dists[!$is_follow][$neighbor_node] = $dists[$is_follow][$node] + $x + 1;
                $queue->insert([$neighbor_node, !$is_follow], -$dists[!$is_follow][$neighbor_node]);
            }
        }
    }
}

echo min($dists[true][$n - 1], $dists[false][$n - 1]) . PHP_EOL;



