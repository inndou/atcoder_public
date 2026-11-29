<?php

//[$n] = fscanf(STDIN, "%d");
[$h, $w] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$graphs = [];
$starts = [];
$goals = [];
for($i = 0; $i < $h; $i++) {
    $ss = str_split(trim(fgets(STDIN)));
    $graphs[] = $ss;
    for($j = 0; $j < $w; $j++) {
        if($ss[$j] === 'S') {
            $starts = [$i, $j];
        }
        if($ss[$j] === 'G') {
            $starts = [$i, $j];
        }
    }
}

//$dists = array_fill(0, $h, array_fill(0, $w, array_fill(0, 4, -1)));
//$dists[$starts[0]][$starts[1]][-1] = 0;
//$ys = [1, 0, -1, 0];
//$xs = [0, 1, 0, -1];
//dfs($starts[0], $starts[1], -1, 0);
//echo 'No' . PHP_EOL;
//
//function dfs(int $y, int $x, ?int $dir, $depth, $routes = []) {
//    global $graphs, $ys, $xs, $h, $w, $dists;
//
//    if ($graphs[$y][$x] === 'G') {
//        echo 'Yes' . PHP_EOL;
//        echo implode($routes) . PHP_EOL;
//        exit;
//    }
//
//    if($depth > 10 ** 6) {
//        return;
//    }
//
//    for($dir_neighbor = 0; $dir_neighbor < 4; $dir_neighbor++) {
//        $y_neighbor = $y + $ys[$dir_neighbor];
//        $x_neighbor = $x + $xs[$dir_neighbor];
//
//        // 範囲外
//        if ($y_neighbor < 0 || $h <= $y_neighbor || $x_neighbor < 0 || $w <= $x_neighbor) {
//            continue;
//        }
//
//        // 通過済み
//        if ($dists[$y_neighbor][$x_neighbor][$dir_neighbor] !== -1) {
//            continue;
//        }
//
//        // 障害物
//        if ($graphs[$y_neighbor][$x_neighbor] === '#') {
//            continue;
//        }
//
//        // 同じ
//        if ($graphs[$y][$x] === 'o') {
//            if ($dir !== $dir_neighbor) {
//                continue;
//            }
//        }
//
//        // 異なる
//        if ($graphs[$y][$x] === 'x') {
//            if ($dir === $dir_neighbor) {
//                continue;
//            }
//        }
//
//        $dist_pre = $dists[$y_neighbor][$x_neighbor][$dir_neighbor];
//        $dists[$y_neighbor][$x_neighbor][$dir_neighbor] = $dists[$y][$x][$dir] + 1;
//        $dir_char = match($dir_neighbor) {
//            0 => 'D',
//            1 => 'R',
//            2 => 'U',
//            3 => 'L',
//        };
//        $routes[] = $dir_char;
//        dfs($y_neighbor, $x_neighbor, $dir_neighbor, $depth + 1, $routes);
//        array_pop($routes);
//        $dists[$y_neighbor][$x_neighbor][$dir_neighbor] = $dist_pre;
//    }
//}

//print_r($dists);

$queue = new SplQueue();
$queue->enqueue([...$starts, null]);
$dists = array_fill(0, $h, array_fill(0, $w, array_fill(0, 4, -1)));
$dists[$starts[0]][$starts[1]][null] = 0;

$ys = [1, 0, -1, 0];
$xs = [0, 1, 0, -1];

while ($queue->isEmpty() === false) {
    [$y, $x, $dir] = $queue->dequeue();

    for($dir_neighbor = 0; $dir_neighbor < 4; $dir_neighbor++) {
        $y_neighbor = $y + $ys[$dir_neighbor];
        $x_neighbor = $x + $xs[$dir_neighbor];

        // 範囲外
        if($y_neighbor < 0 || $h <= $y_neighbor || $x_neighbor < 0 || $w <= $x_neighbor) {
            continue;
        }

        // 通過済み
        if($dists[$y_neighbor][$x_neighbor][$dir_neighbor] !== -1) {
            continue;
        }

        // 障害物
        if($graphs[$y_neighbor][$x_neighbor] === '#') {
            continue;
        }

        // 同じ
        if($graphs[$y][$x] === 'o') {
            if($dir !== $dir_neighbor) {
                continue;
            }
        }

        // 異なる
        if($graphs[$y][$x] === 'x') {
            if($dir === $dir_neighbor) {
                continue;
            }
        }

        $queue->enqueue([$y_neighbor, $x_neighbor, $dir_neighbor]);
        $dists[$y_neighbor][$x_neighbor][$dir_neighbor] = $dists[$y][$x][$dir] + 1;
    }
}
print_r($dists);

function search($y, $x, $dir, $dist) {
    global $h, $w, $ys, $xs;

    for($dir_neighbor = 0; $dir_neighbor < 4; $dir_neighbor++) {
        $y_neighbor = $y + $ys[$dir_neighbor];
        $x_neighbor = $x + $xs[$dir_neighbor];

        // 範囲外
        if ($y_neighbor < 0 || $h <= $y_neighbor || $x_neighbor < 0 || $w <= $x_neighbor) {
            continue;
        }

        // 距離
        if($dists[$y])

        search($y_neighbor, $y_neighbor);
    }
}








