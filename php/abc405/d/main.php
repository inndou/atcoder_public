<?php

//[$n] = fscanf(STDIN, "%d");
[$h, $w] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$maps = [];
while ($stdin = trim(fgets(STDIN))) {
	$maps[] = str_split($stdin);
}

$starts = [];
for($i = 0; $i < $h; $i++) {
    for($j = 0; $j < $w; $j++) {
        if($maps[$i][$j] === 'E') {
            $starts[] = [$i, $j];
        }
    }
}

$dists = array_fill(0, $h, array_fill(0, $w, PHP_INT_MAX));
$queue = new SplQueue();
foreach ($starts as [$y, $x]) {
    $dists[$y][$x] = 0;
    $queue->enqueue([$y, $x]);
}

$ys = [-1, 0, 1, 0];
$xs = [0, -1, 0, 1];

while ($queue->isEmpty() === false) {
    [$y, $x] = $queue->dequeue();
    $dist = $dists[$y][$x];

    for ($i = 0; $i < 4; $i++) {
        $y_neighbor = $y + $ys[$i];
        $x_neighbor = $x + $xs[$i];
        // 範囲外
        if ($y_neighbor < 0 || $y_neighbor >= $h || $x_neighbor < 0 || $x_neighbor >= $w) {
            continue;
        }
        // 壁
        if ($maps[$y_neighbor][$x_neighbor] === '#') {
            continue;
        }
        // 探索済み
        if ($dists[$y_neighbor][$x_neighbor] !== PHP_INT_MAX) {
            continue;
        }

        $dists[$y_neighbor][$x_neighbor] = $dist + 1;
        if($i === 0) {
            $maps[$y_neighbor][$x_neighbor] = 'v';
        } elseif($i === 1) {
            $maps[$y_neighbor][$x_neighbor] = '>';
        } elseif($i === 2) {
            $maps[$y_neighbor][$x_neighbor] = '^';
        } else {
            $maps[$y_neighbor][$x_neighbor] = '<';
        }
        $queue->enqueue([$y_neighbor, $x_neighbor]);
    }
}

for($y = 0; $y < $h; $y++) {
    for($x = 0; $x < $w; $x++) {
        echo $maps[$y][$x];
    }
    echo PHP_EOL;
}
















