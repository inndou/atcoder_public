<?php

//[$n] = fscanf(STDIN, "%d");
[$h, $w, $y] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$grids = [];
for($i = 0; $i < $h; $i++) {
    $grids[] = array_map('intval', explode(' ', trim(fgets(STDIN))));
}

$edge_queue = new SplPriorityQueue();
$edge_visiteds = array_fill(0, $h, array_fill(0, $w, false));
for($i = 0; $i < $h; $i++) {
    $edge_queue->insert([$i, 0, $grids[$i][0]], -$grids[$i][0]);
    $edge_visiteds[$i][0] = true;
    if($w - 1 === 0) {
        continue;
    }
    $edge_queue->insert([$i, $w - 1, $grids[$i][$w - 1]], -$grids[$i][$w - 1]);
    $edge_visiteds[$i][$w - 1] = true;
}

for($i = 1; $i < $w - 1; $i++) {
    $edge_queue->insert([0, $i, $grids[0][$i]], -$grids[0][$i]);
    $edge_visiteds[0][$i] = true;
    if($h - 1 === 0) {
        continue;
    }
    $edge_queue->insert([$h - 1, $i, $grids[$h - 1][$i]], -$grids[$h - 1][$i]);
    $edge_visiteds[$h - 1][$i] = true;
}

$year_max = $y;

$queue = new SplQueue();
$visiteds = array_fill(0, $h, array_fill(0, $w, false));
$ys = [1, 0, -1, 0];
$xs = [0, 1, 0, -1];

$ans = 0;
for($year = 1; $year <= $year_max; $year++) {
    while ($edge_queue->isEmpty() === false) {
        if ($year >= $edge_queue->top()[2]) {
            [$y, $x, $a] = $edge_queue->extract();
            $queue->enqueue([$y, $x, $a]);
            $visiteds[$y][$x] = true;
            $ans++;
        } else {
            break;
        }
    }

    while ($queue->isEmpty() === false) {
        [$y, $x, $a] = $queue->dequeue();

        for($dir = 0; $dir < 4; $dir++) {
            $neighbor_y = $y + $ys[$dir];
            $neighbor_x = $x + $xs[$dir];

            // 範囲外
            if ($neighbor_y < 0 || $neighbor_y >= $h || $neighbor_x < 0 || $neighbor_x >= $w) {
                continue;
            }

            // 探索済み
            if ($visiteds[$neighbor_y][$neighbor_x] === true) {
                continue;
            }

            // 水位がok
            if ($year >= $grids[$neighbor_y][$neighbor_x]) {
                $queue->enqueue([$neighbor_y, $neighbor_x, $grids[$neighbor_y][$neighbor_x]]);
                $visiteds[$neighbor_y][$neighbor_x] = true;
                $ans++;
            } else {
                if($edge_visiteds[$neighbor_y][$neighbor_x] === true) {
                    continue;
                }
                $edge_queue->insert([$neighbor_y, $neighbor_x, $grids[$neighbor_y][$neighbor_x]], -$grids[$neighbor_y][$neighbor_x]);
                $edge_visiteds[$neighbor_y][$neighbor_x] = true;
            }
        }
    }

    // 残りの区画
    echo $h * $w - $ans . PHP_EOL;

    if($queue->isEmpty() === false && $edge_queue->isEmpty() === false) {
        exit;
    }
}

// TODO 20251026 実装速度をもうちょっとup




