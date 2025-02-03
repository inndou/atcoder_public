<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$maps = [];
for($i = 0; $i < $n; $i++) {
    [$c] = fscanf(STDIN, "%s");
    $maps[] = str_split($c);
}

for($i = 0; $i < $n; $i++) {
    for($j = 0; $j < $n; $j++) {
        $direction = '';
        $distance = 0;
        if($maps[$i][$j] == 'x') {
            $m = 0;
            while ($m == 0) {
                // 上
                $is_ok = true;
                for ($k = $i - 1; $k >= 0; $k--) {
                    if ($maps[$k][$j] == 'o') {
                        $is_ok = false;
                        break;
                    }
                }
                if ($is_ok === true) {
                    $direction = 'U';
                    $distance = $i + 1;
                    break;
                }

                // 下
                $is_ok = true;
                for ($k = $i + 1; $k < $n; $k++) {
                    if ($maps[$k][$j] == 'o') {
                        $is_ok = false;
                        break;
                    }
                }
                if ($is_ok === true) {
                    $direction = 'D';
                    $distance = $n - $i;
                    break;
                }

                // 左
                $is_ok = true;
                for ($k = $j - 1; $k >= 0; $k--) {
                    if ($maps[$i][$k] == 'o') {
                        $is_ok = false;
                        break;
                    }
                }
                if ($is_ok === true) {
                    $direction = 'L';
                    $distance = $i + 1;
                    break;
                }

                // 右
                $is_ok = true;
                for ($k = $j + 1; $k < $n; $k++) {
                    if ($maps[$i][$k] == 'o') {
                        $is_ok = false;
                        break;
                    }
                }
                if ($is_ok === true) {
                    $direction = 'R';
                    $distance = $n - $i;
                    break;
                }
                $m++;
            }
        }

        if ($direction === 'U') {
            for ($i = 0; $i < $distance; $i++) {
                echo 'U' . ' ' . $i . PHP_EOL;
            }
            for ($i = 0; $i < $distance; $i++) {
                echo 'D' . ' ' . $i . PHP_EOL;
            }
        } else if ($direction === 'D') {
            for ($i = 0; $i < $distance; $i++) {
                echo 'D' . ' ' . $i . PHP_EOL;
            }
            for ($i = 0; $i < $distance; $i++) {
                echo 'U' . ' ' . $i . PHP_EOL;
            }
        } else if ($direction === 'L') {
            for ($i = 0; $i < $distance; $i++) {
                echo 'L' . ' ' . $i . PHP_EOL;
            }
            for ($i = 0; $i < $distance; $i++) {
                echo 'R' . ' ' . $i . PHP_EOL;
            }
        } else if ($direction === 'R') {
            for ($i = 0; $i < $distance; $i++) {
                echo 'R' . ' ' . $i . PHP_EOL;
            }
            for ($i = 0; $i < $distance; $i++) {
                echo 'L' . ' ' . $i . PHP_EOL;
            }
        }
    }
}





