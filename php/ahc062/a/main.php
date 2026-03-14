<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$as = [];
while ($stdin = trim(fgets(STDIN))) {
	$as[] = array_map('intval', explode(' ', $stdin));
}

$queue = new SplPriorityQueue();
$queue->insert([0, 0, 0], 0);
$visiteds = array_fill(0, $n, array_fill(0, $n, false));
$dists = array_fill(0, $n, array_fill(0, $n, PHP_INT_MAX));

$ys = [1, 0, -1, 0, 1, -1, -1, 1];
$xs = [0, 1, 0, -1, 1, 1, -1, -1];

$routes = [];
dfs(0, 0);
foreach($routes as [$y, $x]) {
    echo ($y) . ' ' . ($x) . PHP_EOL;
}


function dfs($y, $x) {
    global $n, $ys, $xs, $visiteds, $routes, $as;

    $visiteds[$y][$x] = true;
    $routes[] = [$y, $x];

    $nexts = [];
    for($dir = 0; $dir < 8; $dir++) {
        $neighbor_y = $y + $ys[$dir];
        $neighbor_x = $x + $xs[$dir];

        // 範囲外
        if($neighbor_y < 0 || $neighbor_y >= $n || $neighbor_x < 0 || $neighbor_x >= $n) {
            continue;
        }
        // 探索済み
        if($visiteds[$neighbor_y][$neighbor_x] === true) {
            continue;
        }

        $nexts[] = [$neighbor_y, $neighbor_x, $as[$neighbor_y][$neighbor_x]];
    }

    usort($nexts, function($a, $b) {
        return $a[2] <=> $b[2];
    });

    if(count($nexts) === 0) {
        return;
    }
    dfs($nexts[0][0], $nexts[0][1]);
}

