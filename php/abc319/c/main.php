<?php

//[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));

$cs = [];
while ($stdin = trim(fgets(STDIN))) {
	$cs[] = array_map('intval', explode(' ', $stdin));
}


$ys = [-1, 0, 1, 0, -1, 1, 1, -1];
$xs = [0, 1, 0, -1, 1, 1, -1, -1];
$false_cnt = 0;
$true_cnt = 0;
for($i = 0; $i < 3; $i++){
    for($j = 0; $j < 3; $j++){
        $routes["{$i}:{$j}"] = true;
        dfs($i, $j, $routes, true);
    }
}
echo $false_cnt / ($true_cnt + $false_cnt) . PHP_EOL;

function dfs(int $y, int $x, array &$routes, bool $is_good) {
    global $ylrs, $x_uniques, $false_cnt, $true_cnt;

    // 再帰完了条件
    if(count($routes) === 9) {
        if($is_good === true) {
            $true_cnt++;
        } else {
            $false_cnt++;
        }
        return;
    }

    for($dir = 0; $dir < 4; $dir++){
        $y_neighbor = $y + $ylrs[$dir];
        $x_neighbor = $x + $x_uniques[$dir];
        $is_good_neighbor = $is_good;

        // 範囲外
        if($x_neighbor < 0 || $x_neighbor >= 3 || $y_neighbor < 0 || $y_neighbor >= 3){
            continue;
        }

        // 探索済み
        if(isset($routes["{$y_neighbor}:{$x_neighbor}"]) === true ) {
            continue;
        }

        // がっかり判定
        if($is_good_neighbor === true){ // falseの場合、そのまま
            // 8方向の判定
            for($dir8 = 0; $dir8 < 8; $dir8++) {
                $check_pass_cnt = 0;
                for($time = -2; $time <= 2; $time++) {
                    if($time === 0) continue;
                    $y_check = $y + $ylrs[$dir8] * $time;
                    $x_check = $x + $x_uniques[$dir8] * $time;
                    if(isset($routes["{$y_check}:{$x_check}"]) === true ) {
                        $check_pass_cnt++;
                    }
                }
                if($check_pass_cnt === 1) {
                    $is_good_neighbor = false;
                    break 1;
                }
            }
        }

        $routes["{$y_neighbor}:{$x_neighbor}"] = true;
        dfs($y_neighbor, $x_neighbor, $routes, $is_good_neighbor);
        unset($routes["{$y_neighbor}:{$x_neighbor}"]);
    }
}






// TODO 20251113 python judgeHorizontal judgeVertical judgeDiagonal のすべてで該当する列のみでok


