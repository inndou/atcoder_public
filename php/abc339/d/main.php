<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$maps = [];
$players = [];
for ($i = 0; $i < $n; $i++) {
    [$s] = fscanf(STDIN, "%s");
    $ss = str_split($s);
    $maps[] = $ss;
    for($j = 0; $j < $n; $j++) {
        if($ss[$j] == 'P') {
            $players[] = [$i, $j];
        }
    }
}

$ys = [1, 0, -1, 0];
$xs = [0, 1, 0, -1];

$queue = new SplPriorityQueue();
$queue->insert([$players[0][0], $players[0][1]], 0);
$queue->insert([$players[1][0], $players[1][1]], 0);
$dists = array_fill(0, $n, array_fill(0, $n, PHP_INT_MAX));
$dists[$players[0][0]][$players[0][1]] = 0;
$dists[$players[1][0]][$players[1][1]] = 0;
$visiteds = array_fill(0, $n, array_fill(0, $n, false));
//$visiteds[$players[0][0]][$players[0][1]] = true;
//$visiteds[$players[1][0]][$players[1][1]] = true;
$player_nums = array_fill(0, $n, array_fill(0, $n, 0));
$player_nums[$players[0][0]][$players[0][1]] = 0;
$player_nums[$players[1][0]][$players[1][1]] = 0;

while ($queue->isEmpty() === false) {
    [$y, $x] = $queue->extract();
    $dist = $dists[$y][$x];

    if($y == 0 && $x == 1) {
        $hoge = '';
    }

//    // ここで判定
//    $player_nums[$y][$x]++; // TODO お互いの道がごっちゃなる // TODO 2頂点ダイクストラ
//    if($player_nums[$y][$x] === 2) {
//        echo $dist . PHP_EOL;
//        exit;
//    }

    // 探索済み
    if($visiteds[$y][$x] === true) {
        continue;
    }
    $visiteds[$y][$x] = true;


    for($i = 0; $i < 4; $i++) {
        $neighbor_y = $y + $ys[$i];
        $neighbor_x = $x + $xs[$i];

        // 範囲外
        if($neighbor_y >= $n || $neighbor_y < 0 || $neighbor_x >= $n || $neighbor_x < 0) {
            continue;
        }

        // 壁
        if($maps[$neighbor_y][$neighbor_x] === '#') {
            continue;
        }

        // 距離
        $neighbor_dist = $dists[$neighbor_y][$neighbor_x];
        if($neighbor_dist < $dist + 1) {
            continue;
        }

        $queue->insert([$neighbor_y, $neighbor_x], -($dist + 1));
        $dists[$neighbor_y][$neighbor_x] = $dist + 1;
    }
}

var_dump($dists);





























