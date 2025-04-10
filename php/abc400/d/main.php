<?php

//[$n] = fscanf(STDIN, "%d");
[$h, $w] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
$grids = [];
for($i = 0; $i < $h; $i++) {
    $grids[] = str_split(trim(fgets(STDIN)));
}
[$a, $b, $c, $d] = fscanf(STDIN, "%d %d %d %d");
$a--;
$b--;
$c--;
$d--;

// 頂点が存在しない場合は空の配列

// 初期値
$queue = new SplPriorityQueue();
$dists= array_fill(0, $h, array_fill(0, $w, PHP_INT_MAX));
$visiteds = array_fill(0, $h, array_fill(0, $w, false));

$start_nodes = [$a, $b];
$queue->insert($start_nodes, 0);
$dists[$a][$b] = 0;

$ys = [1, 0, -1, 0];
$xs = [0, 1, 0, -1];

// 探索
while ($queue->isEmpty() === false) {
    $nodes = $queue->extract();
    [$y, $x] = $nodes;

    // 探索済み
    if($visiteds[$y][$x] === true) {
        continue;
    }
    $visiteds[$y][$x] = true;

    // 隣接する頂点の探索
    for($i = 0; $i < 4; $i++) {
        $neighbor_y = $y + $ys[$i];
        $neighbor_x = $x + $xs[$i];

        // 範囲外
        if($neighbor_y < 0 || $h <= $neighbor_y || $neighbor_x < 0 || $w <= $neighbor_x) {
            continue;
        }

//        if($y == 6 && $x ==3) {
//            $hoge = '';
//        }

        // コスト
        if($grids[$neighbor_y][$neighbor_x] === '#') { // 壁
            // 壁の変形
            $neighbor_dist = 1;
            // 1進む
            // コストの比較
            if ($dists[$neighbor_y][$neighbor_x] > $dists[$y][$x] + $neighbor_dist) {
                // 未探索
                $dists[$neighbor_y][$neighbor_x] = $dists[$y][$x] + $neighbor_dist;
                $queue->insert([$neighbor_y, $neighbor_x], -$dists[$neighbor_y][$neighbor_x]);
            }


            // 2進む
            $neighbor_y += $ys[$i];
            $neighbor_x += $xs[$i];

            // 範囲外
            if($neighbor_y < 0 || $h <= $neighbor_y || $neighbor_x < 0 || $w <= $neighbor_x) {
                continue;
            }
            // コストの比較
            if ($dists[$neighbor_y][$neighbor_x] <= $dists[$y][$x] + $neighbor_dist) {
                continue;
            }

            // 未探索
            $dists[$neighbor_y][$neighbor_x] = $dists[$y][$x] + $neighbor_dist;
            $queue->insert([$neighbor_y, $neighbor_x], -$dists[$neighbor_y][$neighbor_x]);

        } else { // 通常
            $neighbor_dist = 0;

            // コストの比較
            if ($dists[$neighbor_y][$neighbor_x] <= $dists[$y][$x] + $neighbor_dist) {
                continue;
            }

            // 未探索
            $dists[$neighbor_y][$neighbor_x] = $dists[$y][$x] + $neighbor_dist;
            $queue->insert([$neighbor_y, $neighbor_x], -$dists[$neighbor_y][$neighbor_x]);
        }
    }
}

echo $dists[$c][$d] . PHP_EOL;