<?php

//[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$polyominos = [];
$sharp_cnt = 0;
for($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 4; $j++) {
        $line = trim(fgets(STDIN));
//        echo $line . PHP_EOL;
        $polyominos[$i][$j] = str_split($line);
        $sharp_cnt += substr_count($line, "#");
    }
}

if($sharp_cnt !== 16) {
    echo 'No' . PHP_EOL;
    exit;
}

$angles = [0, 90, 180, 270];
foreach ($angles as $angle_0) {
    $array_0 = rotate($polyominos[0], $angle_0);
    foreach ($angles as $angle_1) {
        $array_1 = rotate($polyominos[1], $angle_1);
        // 3つめはそのまま
        $array_2 = $polyominos[2];
        for($pos_0_y = -3; $pos_0_y <= 3; $pos_0_y++) {
            for($pos_0_x = -3; $pos_0_x <= 3; $pos_0_x++) {
                for($pos_1_y = -3; $pos_1_y <= 3; $pos_1_y++) {
                    for($pos_1_x = -3; $pos_1_x <= 3; $pos_1_x++) {
                        for ($pos_2_y = -3; $pos_2_y <= 3; $pos_2_y++) {
                            for ($pos_2_x = -3; $pos_2_x <= 3; $pos_2_x++) {
//                                if(
//                                    $angle_0 == 0
//                                    && $angle_1 == 270
//                                    && $pos_0_y === -1
//                                    && $pos_0_x === 0
//                                    && $pos_1_y === -1
//                                    && $pos_1_x === -1
//                                    && $pos_2_y === 0
//                                    && $pos_2_x === 1
//                                ) {
//                                    $hoge = '';
//                                }
                                $is_ok = true;
                                for ($y = 0; $y < 4; $y++) {
                                    for ($x = 0; $x < 4; $x++) {
                                        if (judge(
                                                $array_0,
                                                $array_1,
                                                $array_2,
                                                $pos_0_y,
                                                $pos_0_x,
                                                $pos_1_y,
                                                $pos_1_x,
                                                $pos_2_y,
                                                $pos_2_x,
                                                $y,
                                                $x
                                        ) === false) {
                                            $is_ok = false;
                                            break 2;
                                        }
                                    }
                                }
                                if($is_ok === true) {
                                    echo 'Yes' . PHP_EOL;
                                    exit;
                                }
                            }
                        }
                    }
                }
            }
        }
    }
}

echo 'No' . PHP_EOL;

function judge(
    array $array_0,
    array $array_1,
    array $array_2,
    int $pos_0_y,
    int $pos_0_x,
    int $pos_1_y,
    int $pos_1_x,
    int $pos_2_y,
    int $pos_2_x,
    int $y,
    int $x
): bool {
    $result = 0;
    if(
        isset($array_0[$y - $pos_0_y][$x - $pos_0_x]) === true
        && $array_0[$y - $pos_0_y][$x - $pos_0_x] === '#'
    ) {
        $result++;
    }
    if(
        isset($array_1[$y - $pos_1_y][$x - $pos_1_x]) === true
        && $array_1[$y - $pos_1_y][$x - $pos_1_x] === '#'
    ) {
        $result++;
    }
    if(
        isset($array_2[$y - $pos_2_y][$x - $pos_2_x]) === true
        && $array_2[$y - $pos_2_y][$x - $pos_2_x] === '#'
    ) {
        $result++;
    }
    if($result === 1) {
        return true;
    } else {
        return false;
    }
}

function rotate(array $array, int $angle): array {
    $results = [];
    for($y = 0; $y < 4; $y++) {
        for($x = 0; $x < 4; $x++) {
            if($angle === 0) {
                $results[$y][$x] = $array[$y][$x];
            } else if($angle === 90) {
                $results[$y][$x] = $array[4 - $x - 1][$y];
            } else if($angle === 180) {
                $results[$y][$x] = $array[4 - $y - 1][4 - $x - 1];
            } else if($angle === 270) {
                $results[$y][$x] = $array[$x][4 - $y - 1];
            } else {
                throw new Exception("Unknown angle value");
            }
        }
    }
    return $results;
}


//for($p = 0; $p < 360; $p += 90) { // polyomino 2
//    for ($q = 0; $q < 360; $q += 90) { // polyomino 3
//        $rotated2s[$p] = rotate($polyominos[1], $p);
//        $rotated3s[$q] = rotate($polyominos[2], $q);
//    }
//}
//
//for($i = -3; $i < 4; $i++) { // polyomino 1
//    for($j = -3; $j < 4; $j++) { // polyomino 1
//        for($k = -3; $k < 4; $k++) { // polyomino 2
//            for($l = -3; $l < 4; $l++) { // polyomino 2
//                for($m = -3; $m < 4; $m++) { // polyomino 3
//                    for($n =-3; $n < 4; $n++) { // polyomino 3
////                        for($o = 0; $o < 360; $o += 90) { // polyomino 1
//                            for($p = 0; $p < 360; $p += 90) { // polyomino 2
//                                for($q = 0; $q < 360; $q += 90) { // polyomino 3
//                                    $boards = array_fill(0, 4, array_fill(0, 4, '.'));
////                                    $rotated1s = rotate($polyominos[0], $o);
//                                    $rotated1s = $polyominos[0];
////                                    $rotated2s = rotate($polyominos[1], $p);
////                                    $rotated3s = rotate($polyominos[2], $q);
//
//                                    if(fillBoard($rotated1s, $i, $j) === false) {
//                                        continue;
//                                    }
//                                    if(fillBoard($rotated2s[$p], $k, $l) === false) {
//                                        continue;
//                                    }
//                                    if(fillBoard($rotated3s[$q], $m, $n) === false) {
//                                        continue;
//                                    }
//
//                                    // 全て埋まっているか
//                                    if(checkBoard($boards) === true) {
//                                        echo "Yes" . PHP_EOL;
//                                        exit;
//                                    }
//                                }
//                            }
////                        }
//                    }
//                }
//            }
//        }
//    }
//}
//echo "No" . PHP_EOL;
//
//function checkBoard(array $array): bool {
//    global $boards;
//    for($i = 0; $i < 4; $i++) {
//        for($j = 0; $j < 4; $j++) {
//            if($boards[$i][$j] !== '#') {
//                return false;
//            }
//        }
//    }
//    return true;
//}
//
//function fillBoard(array $array, $y_offset, $x_offset): bool {
//    global $boards;
//    for($i = 0; $i < 4; $i++) {
//        for($j = 0; $j < 4; $j++) {
//            if($array[$i][$j] === '#') {
//                $board_y = $i + $y_offset;
//                $board_x = $j + $x_offset;
//
//                // 範囲外
//                if($board_y < 0 || $board_y >= 4 || $board_x < 0 || $board_x >= 4) {
//                    return false;
//                }
//
//                // 既に埋まっている
//                if($boards[$board_y][$board_x] === '#') {
//                    return false;
//                }
//
//                $boards[$board_y][$board_x] = '#';
//            }
//        }
//    }
//    return true;
//}
//
//
//function rotate(array $array_inputs, $angle = 90): array {
//    $array_outputs = [];
//    if($angle === 0) {
//        return $array_inputs;
//    } else if($angle === 90) {
//        for ($i = 0; $i < count($array_inputs); $i++) {
//            for ($j = 0; $j < count($array_inputs); $j++) {
//                $array_outputs[$i][$j] = $array_inputs[count($array_inputs) - $j - 1][$i];
//            }
//        }
//        return $array_outputs;
//    } else if($angle === 180) {
//        return rotate(rotate($array_inputs));
//    }  else if($angle === 270) {
//        return rotate(rotate(rotate($array_inputs)));
//    } else {
//        echo 'angle: ' . $angle . PHP_EOL;
//        throw new Exception('angle is 0, 90, 180, 270');
//    }
//}


// TODO 20250824 php(空のボードを埋めている) bitマスクでやる / 範囲の切り出し / ローテートの外持ち / ローテートの1回省略
// TODO 20251120 python (4 * 4 が#かどうか判断している)3枚のタイルから埋まっているかどうか判断するときは、範囲外は空文字として判断する(タイルのずれにより、相互に範囲外ができる)
//   - ポリオミノが余分にある場合、数のバリデーションを行わないとWAになる場合がある

// sample
// ####
// ....
// ....
// ....
// ####
// ....
// ....
// ....
// ####
// ####
// #...
// ....
