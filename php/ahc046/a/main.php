<?php

[$n, $m] = fscanf(STDIN, "%d %d");
$yxs = [];
while ($stdin = trim(fgets(STDIN))) {
	$yxs[] = array_map('intval', explode(' ', $stdin));
}

$maps = array_fill(0, $n, array_fill(0, $n, ','));

for ($i = 1; $i < $m; $i++) {
    [$start_y, $start_x] = $yxs[$i - 1];
    [$goal_y, $goal_x] = $yxs[$i];
    $queue = new SplQueue();
    $queue->enqueue([$start_y, $start_x]);

    $dists = array_fill(0, $n, array_fill(0, $n, PHP_INT_MAX));
    $dists[$start_y][$start_x] = 0;

    $ys = [1, 0, -1, 0];
    $xs = [0, 1, 0, -1];

    while ($queue->isEmpty() === false) {
        [$y, $x] = $queue->dequeue();
        $dist = $dists[$y][$x];

        if ($y === $goal_y && $x === $goal_x) {
            echo $dist . PHP_EOL;
            continue;
        }

        for ($j = 0; $j < 4; $j++) {
            $neighbor_y = $y + $ys[$j];
            $neighbor_x = $x + $xs[$j];

            // 範囲外
            if ($neighbor_y < 0 || $n <= $neighbor_y || $neighbor_x < 0 || $n <= $neighbor_x) {
                continue;
            }

            // 探索済み
            if ($dists[$neighbor_y][$neighbor_x] !== PHP_INT_MAX) {
                continue;
            }

            // 一歩ずつ
            $queue->enqueue([$neighbor_y, $neighbor_x]);
            $dists[$neighbor_y][$neighbor_x] = $dist + 1;
        }
    }
}


