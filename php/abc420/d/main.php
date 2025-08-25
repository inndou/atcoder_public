<?php

//[$n] = fscanf(STDIN, "%d");
[$h, $w] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$maps = [];
$starts = [];
$goals = [];
$i = 0;
while ($stdin = trim(fgets(STDIN))) {
	$as = str_split($stdin);
    $switchs = [0, 1];
    foreach($switchs as $switch) {
        $as_tmps = $as;
        for($j = 0; $j < $w; $j++) {
            if($switch === 1) {
                if($as_tmps[$j] === 'o') {
                    $as_tmps[$j] = '#';
                } else if($as_tmps[$j] === 'x') {
                    $as_tmps[$j] = '.';
                }
            } else {
                if($as_tmps[$j] === 'o') {
                    $as_tmps[$j] = '.';
                } else if($as_tmps[$j] === 'x') {
                    $as_tmps[$j] = '#';
                }
            }

            if($as_tmps[$j] === 'S') {
                $starts = [$i, $j];
            }
            if($as_tmps[$j] === 'G') {
                $goals = [$i, $j];
            }
        }
        $maps[$switch][] = $as_tmps;
    }
    $i++;
}

$ys = [1, 0, -1, 0];
$xs = [0, 1, 0, -1];
$switch = 0;

$queue = new SplQueue();
$queue->enqueue([$starts[0], $starts[1], $switch, 0]);
$dists = array_fill(0, 2, array_fill(0, $h, array_fill(0, $w, PHP_INT_MAX)));
$dists[$switch][$starts[0]][$starts[1]] = 0;

while ($queue->isEmpty() === false) {
    [$y, $x, $switch, $dist] = $queue->dequeue();
//    $dist = $dists[$switch][$y][$x];

    // ゴール
    if($maps[$switch][$y][$x] === 'G') {
        echo $dist . PHP_EOL;
        exit;
    }

    for($i = 0; $i < 4; $i++) {
        $neighbor_y = $y + $ys[$i];
        $neighbor_x = $x + $xs[$i];

        // 範囲外
        if($neighbor_y < 0 || $neighbor_y >= $h || $neighbor_x < 0 || $neighbor_x >= $w) {
            continue;
        }

        // 壁
        if($maps[$switch][$neighbor_y][$neighbor_x] === '#') {
            continue;
        }

        // 探索済み
        if($dists[$switch][$neighbor_y][$neighbor_x] !== PHP_INT_MAX) {
            continue;
        }

        $dists[$switch][$neighbor_y][$neighbor_x] = $dist + 1;
        // スイッチ
        $neighbor_switch = $switch;
        if($maps[$switch][$neighbor_y][$neighbor_x] === '?') {
            $neighbor_switch = $switch === 0 ? 1 : 0;
//            $dists[$neighbor_switch][$neighbor_y][$neighbor_x] = $dist + 1; // TODO
        }
        $queue->enqueue([$neighbor_y, $neighbor_x, $neighbor_switch, $dist + 1]);
    }
}

echo -1 . PHP_EOL;






