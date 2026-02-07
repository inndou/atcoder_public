<?php

[$t] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

for($i = 0; $i < $t; $i++) {
    [$n, $c] = fscanf(STDIN, "%d %d");
    $graphs = [];
    $wall_queues = array_fill(0, $n, []);
    for ($j = 0; $j < $n; $j++) {
        $s = trim(fgets(STDIN));
        $graphs[] = $s;
        for ($k = 0; $k < $n; $k++) {
            if($s[$k] === '#') {
                $wall_queues[$k][] = $j;
            }
        }
    }

    $dps = array_fill(0, $n, array_fill(0, $n, false));
    $dps[$n - 1][$c - 1] = true;
    for($y = $n - 2; $y >= 0; $y-- ) {
        for($x = 0; $x < $n; $x++) {
            if($graphs[$y][$x] === '#') {
                if (
                    ((isset($dps[$y + 1][$x - 1]) === true && $dps[$y + 1][$x - 1] === true)
                    || $dps[$y + 1][$x] === true
                    || (isset($dps[$y + 1][$x + 1]) === true && $dps[$y + 1][$x + 1] === true)
                    ) && $wall_queues[$x][count($wall_queues[$x]) - 1] === $y) {
                    $dps[$y][$x] = true;
                    array_pop($wall_queues[$x]);
                }
            } else {
                if (
                    (isset($dps[$y + 1][$x - 1]) === true && $dps[$y + 1][$x - 1] === true)
                    || $dps[$y + 1][$x] === true
                    || (isset($dps[$y + 1][$x + 1]) === true && $dps[$y + 1][$x + 1] === true)
                ) {
                    $dps[$y][$x] = true;
                }
            }
        }
    }

    echo implode('', array_map(function ($x) {
        if($x === true) {
            return '1';
        }
        return '0';
    }, $dps[0])) . PHP_EOL;
}


//for($i = 0; $i < $t; $i++) {
//    [$n, $c] = fscanf(STDIN, "%d %d");
//    $graphs = [];
//    $wall_queues = array_fill(0, $n, new SplQueue());
//    for($j = 0; $j < $n; $j++) {
//        $s = trim(fgets(STDIN));
//        $graphs[] = $s;
//        for($k = 0; $k < $n; $k++) {
//            if($s[$k] === '#') {
//                $wall_queues[$k]->enqueue($j);
//            }
//        }
//    }
//
//    $ys = [-1, -1, -1];
//    $xs = [-1, 0, 1];
//    $goals = array_fill(0, $n, false);
//    dfs($n - 1, $c - 1);
//    for($j = 0; $j < $n; $j++) {
//        if($goals[$j] === true) {
//            echo 1;
//        } else {
//            echo 0;
//        }
//    }
//    echo PHP_EOL;
//}
//
//function dfs(int $y, int $x) {
//    global $graphs, $ys, $xs, $n, $wall_queues, $goals;
//
//    if($y === 0) {
//        $goals[$x] = true;
//        return;
//    }
//
//    for($dir = 0; $dir < 3; $dir++) {
//        $neighbor_y = $y + $ys[$dir];
//        $neighbor_x = $x + $xs[$dir];
//
//        // 範囲外
//        if($neighbor_y < 0 || $n <= $neighbor_y || $neighbor_x < 0 || $n <= $neighbor_x) {
//            continue;
//        }
//
//        // 壁
//        if($graphs[$neighbor_y][$neighbor_x] === '#') {
//            if($wall_queues[$neighbor_x]->bottom() === $neighbor_x) {
//                $wall_queues[$neighbor_x]->dequeue(); // 一番下が壁
//            } else {
//                continue;
//            }
//        }
//
//        dfs($neighbor_y, $neighbor_x);
//    }
//}



// TODO 20260202 下からのdp
//   - 壁がない場合、ok
//   - 壁がある場合、直下に行けた場合、ok

