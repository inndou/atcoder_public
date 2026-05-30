<?php

//[$n] = fscanf(STDIN, "%d");
[$h, $w] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$grids = [];
$sharp_cnt = 0;
$queue = new SplQueue();
$dists = array_fill(0, $h, array_fill(0, $w, -1));

$starts = [];
for($i = 0; $i < $h; $i++) {
    $ss = str_split(trim(fgets(STDIN)));
    for($j = 0; $j < $w; $j++) {
        if($ss[$j] === '#') {
            $sharp_cnt++;
            $queue->enqueue([$i, $j]);
            $dists[$i][$j] = 0;
            $starts[] = [$i, $j];
        }
    }
    $grids[] = $ss;
}

if($sharp_cnt === 0) {
    for($i = 0; $i < $h; $i++) {
        for($j = 0; $j < $w; $j++) {
            echo '.';
        }
        echo PHP_EOL;
    }
    exit;
} else if($sharp_cnt === $h * $w) {
    for($i = 0; $i < $h; $i++) {
        for($j = 0; $j < $w; $j++) {
            echo '.';
        }
        echo PHP_EOL;
    }
    exit;
}

$ys = [1, 0 ,-1, 0, 1, -1, -1, 1];
$xs = [0, 1, 0 ,-1, 1, 1, -1, -1];
$has_not_zero = false;
while ($queue->isEmpty() === false) {
    [$y, $x] = $queue->dequeue();
    $dist = $dists[$y][$x];
    // 一周完了したら-1
    if($dist !== 0 && $has_not_zero === false) {
        $has_not_zero = true;
        foreach ($starts as [$i, $j]) {
            $dists[$i][$j] = -1;
        }
    }

    for($dir = 0; $dir < 8; $dir++) {
        $y_neighbor = $y + $ys[$dir];
        $x_neighbor = $x + $xs[$dir];

        if($y_neighbor < 0 || $y_neighbor >= $h || $x_neighbor < 0 || $x_neighbor >= $w) {
            continue;
        }

        if($dists[$y_neighbor][$x_neighbor] !== -1) {
            continue;
        }

        $dists[$y_neighbor][$x_neighbor] = $dist + 1;
        $queue->enqueue([$y_neighbor, $x_neighbor]);
    }
}

for($y = 0; $y < $h; $y++) {
    for($x = 0; $x < $w; $x++) {
        if($dists[$y][$x] % 2 === 0) {
            echo '#';
        } else {
            echo '.';
        }
    }
    echo PHP_EOL;
}





















