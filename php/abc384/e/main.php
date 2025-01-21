<?php

[$h, $w, $x] = fscanf(STDIN, "%d %d %d");
[$p, $q] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$maps = [];
while ($stdin = trim(fgets(STDIN))) {
	$maps[] = explode(' ', $stdin);
}

$xs = [1, 0, -1, 0];
$ys = [0, 1, 0, -1];

$queue = new SplPriorityQueue();
$visited = array_fill(0, $h, array_fill(0, $w, false));
$visited[$p - 1][$q - 1] = true;

$queue->insert([$p - 1, $q - 1], 0);
//$strength_self = $maps[$p - 1][$q - 1];
$strength_self = 0;
$is_start = true;

while ($queue->isEmpty() === false) {
    [$start_y, $start_x] = $queue->extract();
    $strength = $maps[$start_y][$start_x];

    if($is_start === true || $strength_self > $strength * $x) {
        $strength_self += $strength;
        $is_start = false;
    } else {
        echo $strength_self . PHP_EOL;
        exit;
    }


    for($i = 0; $i < 4; $i++) {
        $neighbor_y = $start_y + $ys[$i];
        $neighbor_x = $start_x + $xs[$i];

        // 範囲外
        if($neighbor_y < 0 || $neighbor_y >= $h || $neighbor_x < 0 || $neighbor_x >= $w) {
            continue;
        }

        // 探索済み
        if($visited[$neighbor_y][$neighbor_x] === true) {
            continue;
        }

        $visited[$neighbor_y][$neighbor_x] = true;
        $queue->insert([$neighbor_y, $neighbor_x], -$maps[$neighbor_y][$neighbor_x]);
    }
}

if($is_start === true) {
    echo $maps[$p - 1][$q - 1] . PHP_EOL;
} else {
    echo $strength_self . PHP_EOL;
}