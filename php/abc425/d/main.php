<?php

//[$n] = fscanf(STDIN, "%d");
[$h, $w] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$grids = [];
$starts = [];
$i = 0;
while ($stdin = trim(fgets(STDIN))) {
	$ss = str_split($stdin);
    for($j = 0; $j < $w; $j++) {
        if($ss[$j] === '#') {
            $starts[] = [$i, $j];
        }
    }
    $i++;
}

$queue = new SplQueue();
$dists = array_fill(0, $h, array_fill(0, $w, -1));
foreach($starts as $start) {
    $queue->enqueue($start);
    $dists[$start[0]][$start[1]] = 0;
}
$ys = [1, 0, -1, 0];
$xs = [0, 1, 0, -1];
$ans = 0;
while($queue->isEmpty() === false) {
    [$y, $x] = $queue->dequeue();


    $ans++;



    for($i = 0; $i < 4; $i++) {
        $y_neighbor = $y + $ys[$i];
        $x_neighbor = $x + $xs[$i];

        // 範囲外
        if($y_neighbor < 0 || $y_neighbor >= $h || $x_neighbor < 0 || $x_neighbor >= $w) {
            continue;
        }

        // 探索済み
        if($dists[$y_neighbor][$x_neighbor] !== -1) {
            continue;
        }

        // 他に黒あり
        $black_cnt = 0;
        for($j = 0; $j < 4; $j++) {
            $y_check = $y_neighbor + $ys[$j];
            $x_check = $x_neighbor + $xs[$j];
            if($y_check < 0 || $y_check >= $h || $x_check < 0 || $x_check >= $w) {
                continue;
            }
            if($dists[$y_check][$x_check] !== -1
                && $dists[$y_check][$x_check] <= $dists[$y][$x]
            ) { // 同じ距離の場合、ok
                $black_cnt++;
                if($black_cnt >= 2) {
                    continue 2;
                }
            }
        }

        $dists[$y_neighbor][$x_neighbor] = $dists[$y][$x] + 1;
        $queue->enqueue([$y_neighbor, $x_neighbor]);
    }
}

// デバッグ用
//for($i = 0; $i < $h; $i++) {
//    for($j = 0; $j < $w; $j++) {
//        if($dists[$i][$j] === -1) {
//            echo '.';
//        } else {
////            echo $dist[$i][$j];
//            echo '#';
//        }
//    }
//    echo PHP_EOL;
//}

echo $ans . PHP_EOL;













