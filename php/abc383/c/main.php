<?php

//[$n] = fscanf(STDIN, "%d");
[$h, $w, $d] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$grids = [];
while ($stdin = trim(fgets(STDIN))) {
	$grids[] = str_split($stdin);
}

//var_dump($grids);


$starts = [];
for($i = 0; $i < $h; $i++) { // 0
    for($j = 0; $j < $w; $j++) {
        if($grids[$i][$j] === "H") {
            $starts[] = [$i, $j];
        }
    }
}


$queue = new SplQueue();
$dists = array_fill(0, $h, array_fill(0, $w, PHP_INT_MAX));
//$visiteds = array_fill(0, $h, array_fill(0, $w, false));

foreach ($starts as $start_values) {
    $queue->enqueue($start_values);
    [$y, $x] = $start_values;
    $dists[$y][$x] = 0;
}

$ys = [1, 0, -1, 0];
$xs = [0, 1, 0, -1];

while($queue->isEmpty() === false) {
    [$y, $x] = $queue->dequeue();
    $dist = $dists[$y][$x];


    for($i = 0; $i < 4; $i++) {
        $neighbor_y = $ys[$i] + $y;
        $neighbor_x = $xs[$i] + $x;

        // 範囲外
        if($neighbor_y < 0 || $neighbor_y >= $h || $neighbor_x < 0 || $neighbor_x >= $w) {
            continue;
        }

        // 壁
        if($grids[$neighbor_y][$neighbor_x] === "#") {
            continue;
        }

        // 探索済み
        if($dists[$neighbor_y][$neighbor_x] !== PHP_INT_MAX) {
            continue;
        }

        $dists[$neighbor_y][$neighbor_x] = $dist + 1;
        $queue->enqueue([$neighbor_y, $neighbor_x]);
    }
}

$ans = 0;
for($i = 0; $i < $h; $i++) { // 0
    for ($j = 0; $j < $w; $j++) {
        if ($dists[$i][$j] <= $d) {
            $ans++;
        }
    }
}
echo $ans . PHP_EOL;























