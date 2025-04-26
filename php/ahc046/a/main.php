<?php

[$n, $m] = fscanf(STDIN, "%d %d");
$yxs = [];
while ($stdin = trim(fgets(STDIN))) {
	$yxs[] = array_map('intval', explode(' ', $stdin));
}

$maps = array_fill(0, $n, array_fill(0, $n, ','));

[$start_y, $start_x] = $yxs[0];
$queue = new SplQueue();
$queue->enqueue([$start_y, $start_x]);

$dists = array_fill(0, $n, array_fill(0, $n, PHP_INT_MAX));
$dists[$start_y][$start_x] = 0;

$ys = [1, 0, -1, 0];
$xs = [0, 1, 0, -1];

while ($queue->isEmpty() === false) {
    [$y, $x] = $queue->dequeue();
    echo $y . ' ' . $x . PHP_EOL;
    $dist = $dists[$x][$y];
    echo $dist . PHP_EOL;

    for($i = 0; $i < 4; $i++) {
        $neighbor_y = $y + $ys[$i];
        $neighbor_x = $x + $xs[$i];

        // 範囲外
        if ($neighbor_y < 0 || $n <= $neighbor_y || $neighbor_x < 0 || $n <= $neighbor_x) {
            continue;
        }

        // 探索済み
        if ($dists[$neighbor_y][$neighbor_x] !== PHP_INT_MAX) {
            continue;
        }

        $queue->enqueue([$neighbor_y, $neighbor_x]);
        $dists[$neighbor_y][$neighbor_x] = $dist + 1;
    }
}



