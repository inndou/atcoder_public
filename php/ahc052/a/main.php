<?php

$ys = [1, 0, -1, 0];
$xs = [0, 1, 0, -1];

//[$n] = fscanf(STDIN, "%d");
/**
 * $n = 30; // マス
 * $m = 10; // ロボットの台数
 * $k = 10; // ボタンの数
 *
 * 2 * $n ** 2 // 操作回数の上限
 *
 */
[$n, $robot_num, $button_num] = fscanf(STDIN, "%d %d %d");
$manipulation_max = 2 * $n ** 2;

$is_paints = array_fill(0, $n, array_fill(0, $n, false));

// ロボットの初期位置
$robot_pos = array_fill(0, $robot_num, []);
for($i = 0; $i < $robot_num; $i++) {
    [$y, $x] = fscanf(STDIN, "%d %d");
    $robot_pos[$i] = [$y, $x];
    $is_paints[$y][$x] = true; // 初期位置は塗られている
}

$vertical_walls = [];
for($i = 0; $i < 30; $i++) { // 30 * 29
    $vertical_walls[$i] = array_map('intval', str_split(trim(fgets(STDIN))));
}
$horizontal_walls = [];
for($i = 0; $i < 29; $i++) { // 29 * 30
    $horizontal_walls[$i] = array_map('intval', str_split(trim(fgets(STDIN))));
}


$buttons = [
    'D D D D D D D D D D',
    'R R R R R R R R R R',
    'U U U U U U U U U U',
    'L L L L L L L L L L',
    'L U U L L U D U D L',
    'L S U U S D L D U U',
    'D D D D U D S D U S',
    'U S U D S U L S D L',
    'D R R R L L L S L S',
    'L R S U S R D D R L',
];
foreach ($buttons as $button_value) {
    echo $button_value . PHP_EOL;
}


$manipulation_cnt = 0;
while($manipulation_cnt < $manipulation_max) {
// まだ塗られていない場所の探索
    [$is_not_paint_y, $is_not_paint_x] = findNotPainted();
    if ($is_not_paint_y === -1 && $is_not_paint_x === -1) {
        // 全て塗られている
        exit;
    }

    // 一番近いロボットの探索
    [$robot, $routes] = findNearestRobot($is_not_paint_y, $is_not_paint_x);
    $routes = array_reverse($routes); // 逆にする

    // ロボットの移動と塗りつぶし
    for($robot = 0; $robot < $robot_num; $robot++) {
        moveRobot($robot, $routes);
    }

    // 出力
    foreach ($routes as $route) {
        if($route === 'D') {
            echo '0' . PHP_EOL;
        } else if($route === 'R') {
            echo '1' . PHP_EOL;
        } else if($route === 'U') {
            echo '2' . PHP_EOL;
        } else if($route === 'L') {
            echo '3' . PHP_EOL;
        }

        $manipulation_cnt++;
        if($manipulation_cnt >= $manipulation_max) {
            exit;
        }
    }
}

// ロボットの移動と塗りつぶし
function moveRobot(int $robot, array $routes): void {
    global $n, $robot_pos, $is_paints, $vertical_walls, $horizontal_walls;

    [$y, $x] = $robot_pos[$robot];

    foreach ($routes as $route) {
        // 範囲外
        if($route === 'D' && $y + 1 >= $n) { // 下
            continue;
        } else if($route === 'R' && $x + 1 >= $n) { // 右
            continue;
        } else if($route === 'U' && $y - 1 < 0) { // 上
            continue;
        } else if($route === 'L' && $x - 1 < 0) { // 左
            continue;
        }

        // 壁
        if($route === 'D' && $horizontal_walls[$y][$x] === 1) { // 下
            continue;
        } else if($route === 'R' && $vertical_walls[$y][$x] === 1) { // 右
            continue;
        } else if($route === 'U' && $horizontal_walls[$y - 1][$x] === 1) { // 上
            continue;
        } else if($route === 'L' && $vertical_walls[$y][$x - 1] === 1) { // 左
            continue;
        }

        if($route === 'D') { // 下
            $y += 1;
        } else if($route === 'R') { // 右
            $x += 1;
        } else if($route === 'U') { // 上
            $y -= 1;
        } else if($route === 'L') { // 左
            $x -= 1;
        }

        // 塗りつぶし
        $is_paints[$y][$x] = true;
    }

    // ロボットの位置更新
    $robot_pos[$robot] = [$y, $x];
}



// まだ塗られていない場所の探索
function findNotPainted(): array {
    global $n, $is_paints;
    for ($y = 0; $y < $n; $y++) {
        for ($x = 0; $x < $n; $x++) {
            if ($is_paints[$y][$x] === false) {
                return [$y, $x];
            }
        }
    }
    return [-1, -1];
}

// 一番近いロボットの探索(幅優先にすべき)
function findNearestRobot(int $is_not_paint_y, int $is_not_paint_x): array {
    global $n, $is_paints, $robot_pos, $ylrs, $x_uniques, $vertical_walls, $horizontal_walls;

    $queue = new SplPriorityQueue();
    $queue->insert([$is_not_paint_y, $is_not_paint_x, []], 0);
    $dists = array_fill(0, $n, array_fill(0, $n, PHP_INT_MAX));
    $dists[$is_not_paint_y][$is_not_paint_x] = 0;
    $dist_arrange = 0;

    while ($queue->isEmpty() === false) {
        [$y , $x, $routes] = $queue->extract();
        $dist = $dists[$y][$x];

        // ロボットがいる
        if(in_array([$y, $x], $robot_pos, true) === true) {
            return [array_search([$y, $x], $robot_pos, true), $routes];
        }

        for($dir = 0; $dir < 4; $dir++) {
            $neighbor_y = $y + $ylrs[$dir];
            $neighbor_x = $x + $x_uniques[$dir];
            $neighbor_routes = $routes;

            // 範囲外
            if($neighbor_y < 0 || $neighbor_y >= $n || $neighbor_x < 0 || $neighbor_x >= $n) {
                continue;
            }

            // 探索済み
            if($dists[$neighbor_y][$neighbor_x] !== PHP_INT_MAX) {
                continue;
            }

            // 壁
            if($dir === 0 && $horizontal_walls[$y][$x] === 1) { // 下
                continue;
            } else if($dir === 1 && $vertical_walls[$y][$x] === 1) { // 右
                continue;
            } else if($dir === 2 && $horizontal_walls[$y - 1][$x] === 1) { // 上
                continue;
            } else if($dir === 3 && $vertical_walls[$y][$x - 1] === 1) { // 左
                continue;
            }

            $dir_char = '';
            if($dir === 0) { // 逆にしている
                $dir_char = 'U';
            } else if($dir === 1) {
                $dir_char = 'L';
            } else if($dir === 2) {
                $dir_char = 'D';
            } else if($dir === 3) {
                $dir_char = 'R';
            }

            if($is_paints[$y][$x] === true) {
                $dist_plus = 1.6;
            } else {
                $dist_plus = 1;
            }

            $dists[$neighbor_y][$neighbor_x] = $dist + $dist_plus + $dist_arrange * 0.0001; // 同じ距離なら探索順に優先度を上げる
            $neighbor_routes[] = $dir_char;
            $queue->insert([$neighbor_y, $neighbor_x, $neighbor_routes], -($dist + $dist_plus + $dist_arrange * 0.0001) ); // 優先度付きキューなので負の値を入れる
            $dist_arrange++;
        }
    }

    return [-1, []];
}














