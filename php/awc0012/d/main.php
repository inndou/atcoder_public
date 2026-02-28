<?php

//[$k] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$graphs = [];
for($i = 0; $i < $n; $i++) {
    [$s] = fscanf(STDIN, "%s");
    $graphs[] = str_split($s);
}

//print_r($graphs);

// 初期値
$queue = new SplPriorityQueue();
$dists= array_fill(0, $n, array_fill(0, $m, PHP_INT_MAX));
$visiteds = array_fill(0, $n, array_fill(0, $m, false));

$queue->insert([0, 0], 0);
$dists[0][0] = 0;

$ys = [1, 0, -1, 0];
$xs = [0, 1, 0, -1];

// 探索
while ($queue->isEmpty() === false) {
    [$y, $x] = $queue->extract();
    $dist = $dists[$y][$x];

    // 探索済み
    if($visiteds[$y][$x] === true) {
        continue;
    }
    $visiteds[$y][$x] = true;

    // 隣接する頂点の探索
    for($dir = 0; $dir < 4; $dir++) {
        $neighbor_y = $y + $ys[$dir];
        $neighbor_x = $x + $xs[$dir];

        // 範囲外
        if ($neighbor_y < 0 || $neighbor_y >= $n || $neighbor_x < 0 || $neighbor_x >= $m) {
            continue;
        }

        // 距離の比較
        if($graphs[$neighbor_y][$neighbor_x] === '#') {
            $neighbor_dist = 1;
        } else {
            $neighbor_dist = 0;
        }
        if ($dists[$neighbor_y][$neighbor_x] <= $dist + $neighbor_dist) {
            continue;
        }

        $dists[$neighbor_y][$neighbor_x] = $dist + $neighbor_dist;
        $queue->insert([$neighbor_y, $neighbor_x], -$dists[$neighbor_y][$neighbor_x]);
    }
}

echo $dists[$n - 1][$m - 1], PHP_EOL;






