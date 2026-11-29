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


$max = 0;
$global_visiteds = array_fill(0, $h, array_fill(0, $w, false));
for($i = 0; $i < $h; $i++) {
    for($j = 0; $j < $w; $j++) {
        if($global_visiteds[$i][$j] === true) {
            continue;
        }
        $global_visiteds[$i][$j] = true;
//        $local_visiteds = array_fill(0, $h, array_fill(0, $w, false));
        $local_visiteds = [];
        $local_visiteds[$i][$j] = true;
        $ans = [];
        dfs($i, $j);
		$max = max(count($ans) + 1, $max); // 自身の値を必ず含む
    }
}
echo $max . PHP_EOL;


function dfs($y, $x) {
    global $grids, $local_visiteds, $global_visiteds, $inversion, $h, $w, $ylrs, $x_uniques, $cnt;


    // 自身が磁石
    if($grids[$y][$x] === '#') {
        return;
    }

    $has_magnet = false;
    for($i = 0; $i < 4; $i++) { // 4方向が磁石の場合、完了
        $neighbor_y = $y + $ylrs[$i];
        $neighbor_x = $x + $x_uniques[$i];

        // 範囲外
        if($neighbor_y < 0 || $neighbor_y >= $h || $neighbor_x < 0 || $neighbor_x >= $w) {
            continue;
        }

        // 磁石
        if($grids[$neighbor_y][$neighbor_x] === '#') {
            $has_magnet = true;
            break;
        }
    }
    if($has_magnet === true) {
        return;
    }

    for($i = 0; $i < 4; $i++) { // 4方向が磁石の場合、完了
        $neighbor_y = $y + $ylrs[$i];
        $neighbor_x = $x + $x_uniques[$i];

        // 範囲外
        if($neighbor_y < 0 || $neighbor_y >= $h || $neighbor_x < 0 || $neighbor_x >= $w) {
            continue;
        }

        // 探索済み
        if(isset($local_visiteds[$neighbor_y][$neighbor_x])) {
            continue;
        }

        $local_visiteds[$neighbor_y][$neighbor_x] = true;
        $global_visiteds[$neighbor_y][$neighbor_x] = true;
        $inversion["{$neighbor_y}:{$neighbor_x}"] = true;
        dfs($neighbor_y, $neighbor_x);
    }
}


// TODO union_findの場合、磁石の真横・真上下のノードを挟んで独立するはずの素集合が繋がってしまう
// TODO dfs/bfsのどちらでもokだが、$local_visiteds を = array_fill(0, $h, array_fill(0, $w, false)); で初期化した場合、TLE/MLEになる