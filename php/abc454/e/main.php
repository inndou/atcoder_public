<?php

[$t] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


// 左上下右の順で優先
$ys = [0, -1, 1, 0];
$xs = [-1, 0, 0, 1];

for($i = 0; $i < $t; $i++) {
    [$n, $a, $b] = fscanf(STDIN, "%d %d %d");
    $a--; $b--;
    if(($a === 0 && $b === 0) || ($a === $n - 1 && $b === $n - 1)) {
        echo 'No' . PHP_EOL;
        continue;
    }

    // バリデ
    if($n % 2 === 0) {
        if($b % 2 === 0) {
            if($a % 2 === 0) {
                echo 'No' . PHP_EOL;
                continue;
            } else {
                echo 'Yes' . PHP_EOL;
            }
        } else {
            if($a % 2 === 0) {
                echo 'Yes' . PHP_EOL;
            } else {
                echo 'No' . PHP_EOL;
                continue;
            }
        }
    } else {
        echo 'No' . PHP_EOL;
        continue;
    }

    $route = '';
    $visiteds = array_fill(0, $n, array_fill(0, $n, false));
    $visiteds[0][0] = true;
    try {
        dfs(0, 0, '') . PHP_EOL;
    } catch (Exception $e) {
        echo $route . PHP_EOL;
    }
}

function dfs($y, $x, $route) {
    global $ys, $xs, $n, $a_cur, $b, $visiteds, $route;

    if($y === $n - 1 && $x === $n - 1) {
        throw new Exception();
    }

    for($dir = 0; $dir < 4; $dir++) {
        $neighbor_y = $y + $ys[$dir];
        $neighbor_x = $x + $xs[$dir];
        // 範囲外
        if($neighbor_y < 0 || $neighbor_y >= $n || $neighbor_x < 0 || $neighbor_x >= $n) {
            continue;
        }
        // 障害物
        if($neighbor_y === $a_cur && $neighbor_x === $b) {
            continue;
        }
        // 探索済み
        if($visiteds[$neighbor_y][$neighbor_x] === true) {
            continue;
        }

        $visiteds[$neighbor_y][$neighbor_x] = true;
        $route .= match($dir) {
            0 => 'L',
            1 => 'U',
            2 => 'D',
            3 => 'R',
        };
        dfs($neighbor_y, $neighbor_x, $route);
    }
}


