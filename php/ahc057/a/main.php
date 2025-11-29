<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $t, $m, $k, $l] = fscanf(STDIN, "%d %d %d %d %d");
// $n: 300
// $t: ステップ数 1000
// $m: 連結目標 10
// $k: 目標サイズ 30
// $l: 空間の長さ 100000
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}
$group_count_over_2s = [];
$nodes = [];
for($group = 0; $group < $n; $group++) {
    [$x, $y, $vx, $vy] = fscanf(STDIN, "%d %d %d %d");
    $nodes[] = [$x, $y, $vx, $vy, $group];
}

// n * ステップ数
// 300 * 1000



// output
// time, node_x, node_y 結合するノード

$dist_nodes = calculateDist();
usort($dist_nodes, function($x, $y) {
    return $x[0] - $y[0];
});

for($i = 0; $i < 1000; $i++) {
    output($i, $i);
}


// TODO キリよく30は難しいのでは？









function output(int $node_cnt, int $time) {
    global $dist_nodes, $group_count_over_2s, $nodes;
    [$dist, $node0, $node1] = $dist_nodes[$node_cnt];
    if(isset($group_count_over_2s[$node0])) {
        $group_count0 = $group_count_over_2s[$node0];
    } else {
        $group_count0 = 1;
    }
    if(isset($group_count_over_2s[$node1])) {
        $group_count1 = $group_count_over_2s[$node1];
    } else {
        $group_count1 = 1;
    }
    $group_count = $group_count0 + $group_count1;
    if($group_count > 30) {
        return;
    }


    [$x0, $y0, $vx0, $vy0, $group0] = $nodes[$node0];
    [$x1, $y1, $vx1, $vy1, $group1] = $nodes[$node1];

    // 更新
    $group = $group0;
    $vx = ($group_count0 * $vx0 + $group_count1 * $vx1) / $group_count;
    $vy = ($group_count0 * $vy0 + $group_count1 * $vy1) / $group_count;
    $nodes[$node0] = [$x0, $y0, $vx, $vy, $group];
    $nodes[$node1] = [$x1, $y0, $vx, $vy, $group];

    // 出力
    $group_count_over_2s[$group] = $group_count;
    unset($group_count_over_2s[$group1]);
    echo "{$time} {$node0} {$node1}" . PHP_EOL;
}

function calculateDist(): array {
    global $nodes, $l;
    $node_length = count($nodes);

    $dist_nodes = [];
    for($node0 = 0; $node0 < $node_length; $node0++) {
        for($node1 = $node0 + 1; $node1 < $node_length; $node1++) {
            [$x0, $y0, $vx0, $vy0] = $nodes[$node0];
            [$x1, $y1, $vx1, $vy1] = $nodes[$node1];
            $dist = round(sqrt(
                (min([$l - abs($x0 - $x1),  abs($x0 - $x1)])) ** 2
                + (min([$l - abs($y0 - $y1), abs($y0 - $y1)])) ** 2
            ));
            $dist_nodes[] = [$dist, $node0, $node1];
        }
    }
    return $dist_nodes;
}































