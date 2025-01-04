<?php

//[$n] = fscanf(STDIN, "%d");
[$h, $w] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$maps = [];
$starts = [];
$height = 0;
while ($stdin = trim(fgets(STDIN))) {
	$tmps = str_split($stdin);
    foreach ($tmps as $width => $tmp) {
        if($tmp === 'S') {
            $starts = [$height, $width];
        }
    }
    $maps[] = $tmps;
    $height++;
}


$dists = array_fill(0, $h, array_fill(0, $w, ['h' => -1, 'w' => -1]));
$queue = new SplQueue();

$queue->enqueue(array_merge($starts, ['h']));
$queue->enqueue(array_merge($starts, ['w']));
$dists[$starts[0]][$starts[1]]['h'] = 0;
$dists[$starts[0]][$starts[1]]['w'] = 0;

$xs = [0, 1, 0, -1];
$ys = [-1, 0, 1, 0];

while(!$queue->isEmpty()) {
    [$y, $x, $h_or_y] = $queue->dequeue();
    $dist = $dists[$y][$x][$h_or_y];



    for($i = 0; $i < 4; $i++) {
        $neighbor_y = $y + $ys[$i];
        $neighbor_x = $x + $xs[$i];
        if($ys[$i] === 0) {
            $neighbor_h_or_w = 'w';
        } else {
            $neighbor_h_or_w = 'h';
        }

        // 探索外
        if($neighbor_y < 0 || $neighbor_y >= $h || $neighbor_x < 0 || $neighbor_x >= $w) {
            continue;
        }

        // 探索済み
        if($dists[$neighbor_y][$neighbor_x][$neighbor_h_or_w] !== -1) {
            continue;
        }

        // 壁
        if($maps[$neighbor_y][$neighbor_x] === '#') {
            continue;
        }

        // 方向違い
        if($h_or_y !== '' && $h_or_y === $neighbor_h_or_w) {
            continue;
        }

        if($maps[$neighbor_y][$neighbor_x] === 'G') {
            echo $dist + 1 . PHP_EOL;
            exit;
        }

        $dists[$neighbor_y][$neighbor_x][$neighbor_h_or_w] = $dist + 1;
        $queue->push([$neighbor_y, $neighbor_x, $neighbor_h_or_w]);
    }
}

echo -1 . PHP_EOL;
exit;
