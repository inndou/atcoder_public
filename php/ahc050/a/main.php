<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$maps = [];
while ($stdin = trim(fgets(STDIN))) {
	$maps[] = str_split($stdin);
}



$actions = [];
$adjacent_ys = [1, 0, -1, 0];
$adjacent_xs = [0, 1, 0, -1];
$diagonal_ys = [1, 1, -1, -1];
$diagonal_xs = [1, -1, 1, -1];
$initial_evaluations = array_fill(0, $n, array_fill(0, $n, 0));
for ($y = 0; $y < $n; $y++) { // 初期評価
    for ($x = 0; $x < $n; $x++) {
        // 各マス
        // 壁
        if ($maps[$y][$x] === '#') {
            $initial_evaluations[$y][$x] = -1;
            continue;
        }

        for ($dir = 0; $dir < 4; $dir++) { // 上下左右
            $y_neighbor = $y + $adjacent_ys[$dir];
            $x_neighbor = $x + $adjacent_xs[$dir];

            // 範囲外の場合、評価+0
            if ($y_neighbor < 0 || $n <= $y_neighbor || $x_neighbor < 0 || $n <= $x_neighbor) {
                continue;
            }

            // 空白の場合、評価+1
            if ($maps[$y_neighbor][$x_neighbor] === '.') {
                $initial_evaluations[$y][$x] += 0.25;
            }
        }

        for ($dir = 0; $dir < 4; $dir++) { // 斜め
            $y_neighbor = $y + $diagonal_ys[$dir];
            $x_neighbor = $x + $diagonal_xs[$dir];

            // 範囲外の場合、評価+0
            if ($y_neighbor < 0 || $n <= $y_neighbor || $x_neighbor < 0 || $n <= $x_neighbor) {
                continue;
            }

            // 壁の場合、評価+0.2
            if ($maps[$y_neighbor][$x_neighbor] === '#') {
                $initial_evaluations[$y][$x] += 0.1;
            }
        }
    }
}

$multiple = 1.0; // 評価の倍率
while(true) {
    $evaluations = $initial_evaluations; // 評価を初期化
    for ($y = 0; $y < $n; $y++) {
        for ($x = 0; $x < $n; $x++) {
            // 各マス
            // 壁
            if ($maps[$y][$x] === '#') {
                $evaluations[$y][$x] = -1;
                continue;
            }

            $wall_cnt = 0;
            for ($dir = 0; $dir < 4; $dir++) { // 上下左右
                $y_neighbor = $y + $adjacent_ys[$dir];
                $x_neighbor = $x + $adjacent_xs[$dir];

                // 範囲外の場合、評価+0
                if ($y_neighbor < 0 || $n <= $y_neighbor || $x_neighbor < 0 || $n <= $x_neighbor) {
                    $wall_cnt++;
                    continue;
                }

                // 空白の場合、評価+1
                if ($maps[$y_neighbor][$x_neighbor] === '.') {
//                    $evaluations[$y][$x] += 1 * $multiple;
                } else {
                    $wall_cnt++;
                }
            }

            if($wall_cnt === 0) {
                $evaluations[$y][$x] += 0.5 * $multiple;
            } else if($wall_cnt === 1) {
                $evaluations[$y][$x] += 0.3 * $multiple;
            } else if($wall_cnt === 2) {
                $evaluations[$y][$x] += 0.3 * $multiple;
            } else if($wall_cnt === 3) {
                $evaluations[$y][$x] += 0.1 * $multiple;
            } else if($wall_cnt === 4) {
                $evaluations[$y][$x] += 0.0 * $multiple;
            }

            $diagonal_cnt = 0;
            for ($dir = 0; $dir < 4; $dir++) { // 斜め
                $y_neighbor = $y + $diagonal_ys[$dir];
                $x_neighbor = $x + $diagonal_xs[$dir];

                // 範囲外の場合、評価+0
                if ($y_neighbor < 0 || $n <= $y_neighbor || $x_neighbor < 0 || $n <= $x_neighbor) {
                    continue;
                }

                // 壁の場合、評価+0.2
                if ($maps[$y_neighbor][$x_neighbor] === '#') {
//                    $evaluations[$y][$x] += 0.2 * $multiple;
                    $diagonal_cnt++;
//                } else {
                }
            }

            if($diagonal_cnt === 0) {
                $evaluations[$y][$x] += 0.0 * $multiple;
            } else if($diagonal_cnt === 1) {
                $evaluations[$y][$x] += 0.2 * $multiple;
            } else if($diagonal_cnt === 2) {
                $evaluations[$y][$x] += 0.6 * $multiple;
            } else if($diagonal_cnt === 3) {
                $evaluations[$y][$x] += 0.7 * $multiple;
            } else if($diagonal_cnt === 4) {
                $evaluations[$y][$x] += 1.0 * $multiple;
            }
        }
    }

    $multiple *= 0.99; // 評価の倍率を下げる

    // 評価の高い順にソート(壁は除く)
    $flatten_maps = [];
    for ($y = 0; $y < $n; $y++) {
        for ($x = 0; $x < $n; $x++) {
            // 壁
            if ($evaluations[$y][$x] === -1) {
                continue;
            }
            $flatten_maps[] = [$evaluations[$y][$x], $y, $x];
        }
    }

    if(count($flatten_maps) === 0) {
        // すべてのマスが壁の場合、終了
        break;
    }

    if(count($flatten_maps) < 1000) {
        // すべてのマスが壁の場合、終了
        $hoge = '';
    }
//    echo count($flatten_maps) . PHP_EOL;


    usort($flatten_maps, function ($a, $b) {
        return $b[0] <=> $a[0];
    });

    // 上位k個を取得
    $output_count = 1;
    foreach ($flatten_maps as [$evaluation, $y, $x]) {
        if ($output_count <= 0) {
            break;
        }
        $actions[] = [$y, $x]; // 出力用のアクション
        $output_count--;
        $maps[$y][$x] = '#'; // 壁にする
    }
}

foreach ($actions as [$y, $x]){
    echo "{$y} {$x}" . PHP_EOL;
}



