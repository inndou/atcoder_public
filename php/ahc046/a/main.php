<?php

[$n, $m] = fscanf(STDIN, "%d %d");
$yxs = [];
$yx_trues= [];
while ($stdin = trim(fgets(STDIN))) {
	[$y, $x] = array_map('intval', explode(' ', $stdin));
    $yxs[] = [$y, $x];
    $yx_trues[$y][$x] = true;
}

$maps = array_fill(0, $n, array_fill(0, $n, '.'));

$time = 0;
for ($i = 1; $i < $m; $i++) {
    [$start_y, $start_x] = $yxs[$i - 1];
    [$goal_y, $goal_x] = $yxs[$i];
    $queue = new SplQueue();
    $queue->enqueue([$start_y, $start_x, '', $maps]);

    $dists = array_fill(0, $n, array_fill(0, $n, PHP_INT_MAX));
    $dists[$start_y][$start_x] = 0;

    $ys = [1, 0, -1, 0];
    $xs = [0, 1, 0, -1];

    while ($queue->isEmpty() === false) {
        [$y, $x, $action, $route_maps] = $queue->dequeue();
        $dist = $dists[$y][$x];

        if ($y === $goal_y && $x === $goal_x) {
//            echo $dist . PHP_EOL;
            $maps = $route_maps;
            $time += $dist;
            outputAns($action);

            continue;
        }

        for ($j = 0; $j < 4; $j++) {
            $direction_char = deployDirectionChar($j);
            $action_tmp = $action;
            $route_map_tmps = $route_maps;

            $action_chars = ['M', 'S']; // move, slide
            foreach ($action_chars as $action_char) {
                if($action_char === 'M') {
                    [$neighbor_y, $neighbor_x] = [$y + $ys[$j], $x + $xs[$j]];
                } else if($action_char === 'S') {
                    [$neighbor_y, $neighbor_x] = guessSlideNeighborPos($y, $x, $direction_char);
                }

                // 範囲外
                if ($neighbor_y < 0 || $n <= $neighbor_y || $neighbor_x < 0 || $n <= $neighbor_x) {
                    continue;
                }

                // 探索済み
                if ($dists[$neighbor_y][$neighbor_x] !== PHP_INT_MAX) {
                    continue;
                }

                // 障害物
                if($route_map_tmps[$neighbor_y][$neighbor_x] === '#') {
                    continue;
                }


                if(
                    (($time < 50) && ($time % 5 === 1))
                    || (($time >= 50) && ($time < 250) && ($time % 10 === 1))
                    || (($time >= 250) && ($time < 1000) && ($time % 30 === 1))
                ) {

                    if($direction_char === 'D') {
                        if(
                            isset($route_map_tmps[$y][$x + 1]) === true
                            && $route_map_tmps[$y][$x + 1] !== '#'
                            && isset($yx_trues[$y][$x + 1]) === false
                        ) {
                            $route_map_tmps[$y][$x + 1] = '#';
                            $wall_action_char = 'A';
                            $wall_direction_char = 'R';
                            $action_tmp = $action_tmp . $wall_action_char . $wall_direction_char;
                        }
                    } else if($direction_char === 'R') {
                        if (
                            isset($route_map_tmps[$y - 1][$x]) === true
                            && $route_map_tmps[$y - 1][$x] !== '#'
                            && isset($yx_trues[$y - 1][$x]) === false
                        ) {
                            $route_map_tmps[$y - 1][$x] = '#';
                            $wall_action_char = 'A';
                            $wall_direction_char = 'U';
                            $action_tmp = $action_tmp . $wall_action_char . $wall_direction_char;
                        }
                    } else if($direction_char === 'U') {
                        if(
                            isset($route_map_tmps[$y][$x - 1]) === true
                            && $route_map_tmps[$y][$x - 1] !== '#'
                            && isset($yx_trues[$y][$x - 1]) === false
                        ) {
                            $route_map_tmps[$y][$x - 1] = '#';
                            $wall_action_char = 'A';
                            $wall_direction_char = 'L';
                            $action_tmp = $action_tmp . $wall_action_char . $wall_direction_char;
                        }
                    } else if($direction_char === 'L') {
                        if (
                            isset($route_map_tmps[$y + 1][$x]) === true
                            && $route_map_tmps[$y + 1][$x] !== '#'
                            && isset($yx_trues[$y + 1][$x]) === false
                        ) {
                            $route_map_tmps[$y + 1][$x] = '#';
                            $wall_action_char = 'A';
                            $wall_direction_char = 'D';
                            $action_tmp = $action_tmp . $wall_action_char . $wall_direction_char;
                        }
                    } else {
                        throw new Exception('Invalid direction char');
                    }

                    $time++;
                }

                $queue->enqueue([$neighbor_y, $neighbor_x, $action_tmp . $action_char . $direction_char, $route_map_tmps]);
                $dists[$neighbor_y][$neighbor_x] = $dist + 1;
            }
        }
    }
}


function outputAns($action) {
    for($i = 0; $i < strlen($action); $i++) {
        echo $action[$i];
        if($i % 2 === 0) {
            echo ' ';
        } else {
            echo PHP_EOL;
        }
    }
}

/**
 * 方角の文字の振り分け
 * @param int $direction_index
 * @return string
 */
function deployDirectionChar(int $direction_index): string {
    switch($direction_index) {
        case 0:
            $direction_char = 'D';
            break;
        case 1:
            $direction_char = 'R';
            break;
        case 2:
            $direction_char = 'U';
            break;
        case 3:
            $direction_char = 'L';
            break;
        default:
            throw new Exception('Invalid direction index');
    }
    return $direction_char;
}

/**
 * スライド移動の隣接座標を取得
 * @param int $y
 * @param int $x
 * @param string $direction_char
 * @return array
 */
function guessSlideNeighborPos(int $y, int $x, string $direction_char): array {
    global $maps;
    $k = 1;
    if($direction_char === 'D') {
        while(isset($maps[$y + $k][$x]) && $maps[$y + $k][$x] === '.') {
            $k++;
        }
        $k--;
        $neighbor_y = $y + $k;
        $neighbor_x = $x;
    } else if($direction_char === 'R') {
        while(isset($maps[$y][$x + $k]) && $maps[$y][$x + $k] === '.') {
            $k++;
        }
        $k--;
        $neighbor_y = $y;
        $neighbor_x = $x + $k;
    } else if($direction_char === 'U') {
        while(isset($maps[$y - $k][$x]) && $maps[$y - $k][$x] === '.') {
            $k++;
        }
        $k--;
        $neighbor_y = $y - $k;
        $neighbor_x = $x;
    } else if($direction_char === 'L') {
        while(isset($maps[$y][$x - $k]) && $maps[$y][$x - $k] === '.') {
            $k++;
        }
        $k--;
        $neighbor_y = $y;
        $neighbor_x = $x - $k;
    } else {
        throw new Exception('Invalid direction char');
    }

    return [$neighbor_y, $neighbor_x];
}



