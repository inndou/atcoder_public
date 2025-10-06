<?php

//[$n] = fscanf(STDIN, "%d");
[$h, $w] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$grids = [];
for($i = 0; $i < $h; $i++) {
    $ss = str_split(trim(fgets(STDIN)));
    $grids[] = $ss;
}


$ys = [1, 0, -1, 0];
$xs = [0, 1, 0, -1];


$ans = 0;
$visited_totals = array_fill(0, $h, array_fill(0, $w, false));
for($i = 0; $i < $h; $i++) {
    for($j = 0; $j < $w; $j++) {
        if($visited_totals[$i][$j] === true) {
            continue;
        }
        $visiteds = array_fill(0, $h, array_fill(0, $w, false));
        $cnt = 0;
        dfs($i, $j);
        $ans = max($ans, $cnt);
    }
}
echo $ans . PHP_EOL;


function dfs($y, $x) {
    global $grids, $visiteds, $visited_totals, $h, $w, $ys, $xs, $cnt;

    // 再帰完了条件
    $visited_totals[$y][$x] = true;
    if($visiteds[$y][$x] === true) {
        return;
    }
    $visiteds[$y][$x] = true;
    $cnt++;

    // 自身が磁石
    if($grids[$y][$x] === '#') {
        return;
    }
    $targets = [];
    for($i = 0; $i < 4; $i++) { // 4方向が磁石の場合、完了
        $neighbor_y = $y + $ys[$i];
        $neighbor_x = $x + $xs[$i];

        // 範囲外
        if($neighbor_y < 0 || $neighbor_y >= $h || $neighbor_x < 0 || $neighbor_x >= $w) {
            continue;
        }

        // 磁石
        if($grids[$neighbor_y][$neighbor_x] === '#') {
            return;
        }

        $targets[] = [$neighbor_y, $neighbor_x];
    }

    foreach ($targets as [$neighbor_y, $neighbor_x]) {
        dfs($neighbor_y, $neighbor_x);
    }
}


// TODO union_findの場合、磁石の真横・真上下のノードを挟んで独立するはずの素集合が繋がってしまう