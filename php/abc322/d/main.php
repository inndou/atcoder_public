<?php

//[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$polyominos = [];
for($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 4; $j++) {
        $polyominos[$i][$j] = str_split(trim(fgets(STDIN)));
    }
}

for($p = 0; $p < 360; $p += 90) { // polyomino 2
    for ($q = 0; $q < 360; $q += 90) { // polyomino 3
        $rotated2s[$p] = rotate($polyominos[1], $p);
        $rotated3s[$q] = rotate($polyominos[2], $q);
    }
}

for($i = -3; $i < 4; $i++) { // polyomino 1
    for($j = -3; $j < 4; $j++) { // polyomino 1
        for($k = -3; $k < 4; $k++) { // polyomino 2
            for($l = -3; $l < 4; $l++) { // polyomino 2
                for($m = -3; $m < 4; $m++) { // polyomino 3
                    for($n =-3; $n < 4; $n++) { // polyomino 3
//                        for($o = 0; $o < 360; $o += 90) { // polyomino 1
                            for($p = 0; $p < 360; $p += 90) { // polyomino 2
                                for($q = 0; $q < 360; $q += 90) { // polyomino 3
                                    $boards = array_fill(0, 4, array_fill(0, 4, '.'));
//                                    $rotated1s = rotate($polyominos[0], $o);
                                    $rotated1s = $polyominos[0];
//                                    $rotated2s = rotate($polyominos[1], $p);
//                                    $rotated3s = rotate($polyominos[2], $q);

                                    if(fillBoard($rotated1s, $i, $j) === false) {
                                        continue;
                                    }
                                    if(fillBoard($rotated2s[$p], $k, $l) === false) {
                                        continue;
                                    }
                                    if(fillBoard($rotated3s[$q], $m, $n) === false) {
                                        continue;
                                    }

                                    // 全て埋まっているか
                                    if(checkBoard($boards) === true) {
                                        echo "Yes" . PHP_EOL;
                                        exit;
                                    }
                                }
                            }
//                        }
                    }
                }
            }
        }
    }
}
echo "No" . PHP_EOL;

function checkBoard(array $array): bool {
    global $boards;
    for($i = 0; $i < 4; $i++) {
        for($j = 0; $j < 4; $j++) {
            if($boards[$i][$j] !== '#') {
                return false;
            }
        }
    }
    return true;
}

function fillBoard(array $array, $y_offset, $x_offset): bool {
    global $boards;
    for($i = 0; $i < 4; $i++) {
        for($j = 0; $j < 4; $j++) {
            if($array[$i][$j] === '#') {
                $board_y = $i + $y_offset;
                $board_x = $j + $x_offset;

                // 範囲外
                if($board_y < 0 || $board_y >= 4 || $board_x < 0 || $board_x >= 4) {
                    return false;
                }

                // 既に埋まっている
                if($boards[$board_y][$board_x] === '#') {
                    return false;
                }

                $boards[$board_y][$board_x] = '#';
            }
        }
    }
    return true;
}


function rotate(array $array_inputs, $angle = 90): array {
    $array_outputs = [];
    if($angle === 0) {
        return $array_inputs;
    } else if($angle === 90) {
        for ($i = 0; $i < count($array_inputs); $i++) {
            for ($j = 0; $j < count($array_inputs); $j++) {
                $array_outputs[$i][$j] = $array_inputs[count($array_inputs) - $j - 1][$i];
            }
        }
        return $array_outputs;
    } else if($angle === 180) {
        return rotate(rotate($array_inputs));
    }  else if($angle === 270) {
        return rotate(rotate(rotate($array_inputs)));
    } else {
        echo 'angle: ' . $angle . PHP_EOL;
        throw new Exception('angle is 0, 90, 180, 270');
    }
}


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
