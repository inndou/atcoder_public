<?php

//[$n] = fscanf(STDIN, "%d");
[$h, $w] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];

$grids = [];
$warps = [];
$i = 0;
while ($stdin = trim(fgets(STDIN))) {
    $ss = str_split($stdin);
	$grids[] = $ss;
    for ($j = 0; $j < $w; $j++) {
        if($ss[$j] !== '.' && $ss[$j] !== '#') {
            $warps[$ss[$j]] ??= [];
            $warps[$ss[$j]][] = [$i, $j];
        }
    }
    $i++;
}

//# debug
//for($i = 0; $i < $h; $i++) {
//    echo implode('', $grids[$i]) . PHP_EOL;
//}
//var_dump($warps);



$queue = new SplQueue();
$queue->enqueue([0, 0]);
$dists = array_fill(0, $h, array_fill(0, $w, -1));
$dists[0][0] = 0;
$visited_warps = [];

$ys = [1, 0, -1, 0];
$xs = [0, 1, 0, -1];

while ($queue->isEmpty() === false) {
    [$y, $x] = $queue->dequeue();
    $dist = $dists[$y][$x];

    for($i = 0; $i < 4; $i++) {
        $neighbor_y = $y + $ys[$i];
        $neighbor_x = $x + $xs[$i];

        // 範囲外
        if ($neighbor_y < 0 || $neighbor_y >= $h || $neighbor_x < 0 || $neighbor_x >= $w) {
            continue;
        }

        // 壁
        if ($grids[$neighbor_y][$neighbor_x] === '#') {
            continue;
        }

        // 探索済み
        if ($dists[$neighbor_y][$neighbor_x] !== -1) {
            continue;
        }

        $queue->enqueue([$neighbor_y, $neighbor_x]);
        $dists[$neighbor_y][$neighbor_x] = $dist + 1;
    }
    // warp
    if($grids[$y][$x] !== '.' && $grids[$y][$x] !== '#') {
        if(isset($visited_warps[$grids[$y][$x]]) === false) {
            foreach($warps[$grids[$y][$x]] as [$warp_y, $warp_x]) {
                // 探索済み
                if ($dists[$warp_y][$warp_x] !== -1) {
                    continue;
                }

                $queue->enqueue([$warp_y, $warp_x]);
                $dists[$warp_y][$warp_x] = $dist + 1;
            }
        }
        $visited_warps[$grids[$y][$x]] = true;
    }
}

//# debug
//for($i = 0; $i < $h; $i++) {
//    echo implode(' ', $dists[$i]) . PHP_EOL;
//}

if($dists[$h - 1][$w - 1] === -1) {
    echo -1 . PHP_EOL;
} else {
    echo $dists[$h - 1][$w - 1] . PHP_EOL;
}











