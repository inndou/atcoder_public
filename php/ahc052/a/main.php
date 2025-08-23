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

// ロボットの初期位置
$robot_pos = array_fill(0, $robot_num, []);
for($i = 0; $i < $robot_num; $i++) {
    [$is_not_paint_y, $is_not_paint_x] = fscanf(STDIN, "%d %d");
    $robot_pos[$i] = [$is_not_paint_y, $is_not_paint_x];
}

$vertical_walls = [];
for($i = 0; $i < 30; $i++) { // 30 * 29
    $vertical_walls[$i] = array_map('intval', str_split(trim(fgets(STDIN))));
}
$horizontal_walls = [];
for($i = 0; $i < 29; $i++) { // 29 * 30
    $horizontal_walls[$i] = array_map('intval', str_split(trim(fgets(STDIN))));
}

//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}
// TODO ぐるぐる用と探索用を用意する？

$buttons = [
    'D D D D D D D D D D',
    'R R R R R R R R R R',
    'U U U U U U U U U U',
    'D D D D D D D D D D',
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

$is_paints = array_fill(0, $n, array_fill(0, $n, false));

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

    foreach ($routes as $route) {
        if($route === 'D') {
            echo '0' . PHP_EOL;
        } else if($route === 'U') {
            echo '1' . PHP_EOL;
        } else if($route === 'R') {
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
    global $n, $robot_num, $robot_pos, $ys, $xs, $vertical_walls, $horizontal_walls;

    $queue = new SplQueue();
    $queue->enqueue([$is_not_paint_y, $is_not_paint_x, []]);
    $dists = array_fill(0, $n, array_fill(0, $n, PHP_INT_MAX));
    $dists[$is_not_paint_y][$is_not_paint_x] = 0;

    while ($queue->isEmpty() === false) {
        [$y , $x, $routes] = $queue->dequeue();
        $dist = $dists[$y][$x];

        // ロボットがいる
        if(in_array([$y, $x], $robot_pos, true) === true) {
            return [array_search([$y, $x], $robot_pos, true), $routes];
        }

        for($dir = 0; $dir < 4; $dir++) {
            $neighbor_y = $y + $ys[$dir];
            $neighbor_x = $x + $xs[$dir];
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
            if($dir === 0) {
                $dir_char = 'D';
            } else if($dir === 1) {
                $dir_char = 'R';
            } else if($dir === 2) {
                $dir_char = 'U';
            } else if($dir === 3) {
                $dir_char = 'L';
            }

            $dists[$neighbor_y][$neighbor_x] = $dist + 1;
            $neighbor_routes[] = $dir_char;
            $queue->enqueue([$neighbor_y, $neighbor_x, $neighbor_routes]);
        }
    }

    return [-1, []];
}














