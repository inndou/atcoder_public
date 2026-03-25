<?php

//[$n] = fscanf(STDIN, "%d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

[$t] = fscanf(STDIN, "%d");

for($i = 0; $i < $t; $i++) {
    [$h, $w] = fscanf(STDIN, "%d %d");
    $maps = [];
    for($j = 0; $j < $h; $j++) {
        [$s] = fscanf(STDIN, "%s");
        $maps[] = str_split($s);
    }
//    var_dump($maps);

    $has_squires = array_fill(0, $h, array_fill(0, $w, false));
    for($j = 0; $j < $h - 1; $j++) {
        for ($k = 0; $k < $w - 1; $k++) {
            if($maps[$j][$k] === '#') {
                if(hasSquire($j, $k) === true) {
                    $has_squires[$j][$k] = true;
                    $has_squires[$j + 1][$k] = true;
                    $has_squires[$j][$k + 1] = true;
                    $has_squires[$j + 1][$k + 1] = true;
                }
            }
        }
    }

//    var_dump($has_squires);
    // 左上からの貪欲
    $ans = 0;
    for($j = 1; $j < $h; $j++) {
        for ($k = 1; $k < $w; $k++) {
            if($maps[$j][$k] === '.') continue;

            if($has_squires[$j - 1][$k - 1] === true) { // 左上
                releaseSquire($j, $k, $has_squires);
                $ans++;
                continue;
            }

            if(
                $has_squires[$j - 1][$k] === true // 上
                && (isset($has_squires[$j][$k + 1]) === false || $has_squires[$j][$k + 1] === false) // 右 check
            ) {
                releaseSquire($j, $k, $has_squires);
                $ans++;
                continue;
            }

            if(
                $has_squires[$j][$k - 1] === true // 左
                && (isset($has_squires[$j + 1][$k]) === false || $has_squires[$j + 1][$k] === false) // 下 check
            ) {
                releaseSquire($j, $k, $has_squires);
                $ans++;
                continue;
            }

            if(
                $has_squires[$j][$k] === true // 真下
                && (isset($has_squires[$j][$k + 1]) === false || $has_squires[$j][$k + 1] === false) // 右 check
                && (isset($has_squires[$j + 1][$k]) === false || $has_squires[$j + 1][$k] === false) // 下 check
                && (isset($has_squires[$j + 1][$k + 1]) === false || $has_squires[$j + 1][$k + 1] === false) // 右下 check
            ) {
                releaseSquire($j, $k, $has_squires);
                $ans++;
                continue;
            }

            // 右上
            if(
                isset($has_squires[$j - 1][$k + 1]) === true && $has_squires[$j - 1][$k + 1] === true
                && (isset($has_squires[$j][$k + 1]) === false || $has_squires[$j][$k + 1] === false) // 右 check
                && (isset($has_squires[$j][$k + 2]) === false || $has_squires[$j][$k + 2] === false) // 右 check
            ) {
                releaseSquire($j, $k, $has_squires);
                $ans++;
                continue;
            }

        }
    }
    echo $ans . PHP_EOL;
}

// 解除の範囲を広く考えすぎ
function releaseSquire(int $j, int $k, array &$has_squires): void {
    $has_squires[$j - 1][$k - 1] = false;
    $has_squires[$j - 1][$k] = false;
//    $has_squires[$j - 1][$k + 1] = false;
    $has_squires[$j][$k - 1] = false;
    $has_squires[$j][$k] = false;
//    $has_squires[$j][$k + 1] = false;
//    $has_squires[$j + 1][$k - 1] = false;
//    $has_squires[$j + 1][$k] = false;
//    $has_squires[$j + 1][$k + 1] = false;
}


function hasSquire($y, $x): bool {
    global $maps;

    if($maps[$y][$x] === '.') {
        return true;
    }
    if($maps[$y + 1][$x] === '.') {
        return false;
    }
    if($maps[$y][$x + 1] === '.') {
        return false;
    }
    if($maps[$y + 1][$x + 1] === '.') {
        return false;
    }
    return true;
}
function hasSquireAll($y, $x): bool {
    global $maps, $has_squires;
    // 左上
    if(
        $maps[$y][$x] === '#'
        && $has_squires[$y][$x] === true
        && $has_squires[$y][$x + 1] === true
        && $has_squires[$y + 1][$x + 1] === true
    ) {
        return true;
    }

//
//    // 右上
//    if(
//        isset($maps[$y - 1][$x]) === true && $maps[$y - 1][$x] === '#'
//        && isset($maps[$y - 1][$x + 1]) === true && $maps[$y - 1][$x + 1] === '#'
//        && isset($maps[$y][$x]) === true && $maps[$y][$x] === '#'
//        && isset($maps[$y][$x + 1]) === true && $maps[$y][$x + 1] === '#'
//    ) {
//        return true;
//    }
//
//    // 左下
//    if(
//        isset($maps[$y][$x - 1]) === true && $maps[$y][$x - 1] === '#'
//        && isset($maps[$y][$x]) === true && $maps[$y][$x] === '#'
//        && isset($maps[$y + 1][$x - 1]) === true && $maps[$y + 1][$x - 1] === '#'
//        && isset($maps[$y + 1][$x]) === true && $maps[$y + 1][$x] === '#'
//    ) {
//        return true;
//    }
//
//    // 右下
//    if(
//        isset($maps[$y][$x]) === true && $maps[$y][$x] === '#'
//        && isset($maps[$y][$x + 1]) === true && $maps[$y][$x + 1] === '#'
//        && isset($maps[$y + 1][$x]) === true && $maps[$y + 1][$x] === '#'
//        && isset($maps[$y + 1][$x + 1]) === true && $maps[$y + 1][$x + 1] === '#'
//    ) {
//        return true;
//    }
    return false;
}
