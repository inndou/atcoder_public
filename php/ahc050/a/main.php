<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$maps = [];
while ($stdin = trim(fgets(STDIN))) {
	$maps[] = str_split($stdin);
}


$actions = [];
while(true) {
    $evaluations = array_fill(0, $n, array_fill(0, $n, 0));
    $ys = [1, 0, -1, 0];
    $xs = [0, 1, 0, -1];
    for ($y = 0; $y < $n; $y++) {
        for ($x = 0; $x < $n; $x++) {
            // 各マス
            // 壁
            if ($maps[$y][$x] === '#') {
                $evaluations[$y][$x] = -1;
                continue;
            }

            for ($dir = 0; $dir < 4; $dir++) {
                $y_neighbor = $y + $ys[$dir];
                $x_neighbor = $x + $xs[$dir];

                // 範囲外の場合、評価+0
                if ($y_neighbor < 0 || $n <= $y_neighbor || $x_neighbor < 0 || $n <= $x_neighbor) {
                    continue;
                }

                // 空白の場合、評価+1
                if ($maps[$y_neighbor][$x_neighbor] === '.') {
                    $evaluations[$y][$x] += 1;
                }
            }
        }
    }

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



