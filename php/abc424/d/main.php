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
            if($has_squires[$j - 1][$k - 1] === true) { // 左上
                $has_squires[$j - 1][$k - 1] = false;
                $has_squires[$j - 1][$k] = false;
                $has_squires[$j][$k - 1] = false;
                $has_squires[$j][$k] = false;
                $ans++;
                continue;
            }

            if(
                $has_squires[$j - 1][$k] === true // 上
                && (isset($has_squires[$j][$k + 1]) === false || $has_squires[$j][$k + 1] === false) // 右 check
            ) {
                $has_squires[$j - 1][$k - 1] = false;
                $has_squires[$j - 1][$k] = false;
                $has_squires[$j][$k - 1] = false;
                $has_squires[$j][$k] = false;
                $ans++;
            }

            if(
                $has_squires[$j][$k - 1] === true // 左
                && (isset($has_squires[$j + 1][$k]) === false || $has_squires[$j + 1][$k] === false) // 下 check
            ) {
                $has_squires[$j - 1][$k - 1] = false;
                $has_squires[$j - 1][$k] = false;
                $has_squires[$j][$k - 1] = false;
                $has_squires[$j][$k] = false;
                $ans++;
            }

            if(
                $has_squires[$j][$k] === true // 真下
                && (isset($has_squires[$j][$k + 1]) === false || $has_squires[$j][$k + 1] === false) // 右 check
                && (isset($has_squires[$j + 1][$k]) === false || $has_squires[$j + 1][$k] === false) // 下 check
                && (isset($has_squires[$j + 1][$k + 1]) === false || $has_squires[$j + 1][$k + 1] === false) // 右下 check
            ) {
                $has_squires[$j - 1][$k - 1] = false;
                $has_squires[$j - 1][$k] = false;
                $has_squires[$j][$k - 1] = false;
                $has_squires[$j][$k] = false;
                $ans++;
            }
        }
    }
    echo $ans . PHP_EOL;
}



function hasSquire($y, $x): bool {
    global $maps, $has_squires;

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
