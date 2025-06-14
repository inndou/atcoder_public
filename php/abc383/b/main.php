<?php

//[$n] = fscanf(STDIN, "%d");
[$h, $w, $d] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$maps = [];
while ($stdin = trim(fgets(STDIN))) {
	$maps[] = str_split($stdin);
}

$visiteds = array_fill(0, $h, array_fill(0, $w, false));
// TODO .
for($i = 0; $i < $h; $i++) {
    for($j = 0; $j < $w; $j++) {
        for($k = 0; $k < $h; $k++) {
            for ($l = 0; $l < $w; $l++) {
                if ($maps[$i][$j] === '#') continue;
                if ($maps[$k][$l] === '#') continue;
                $sum = 1;
                for ($dist = 1; $dist <= $d; $dist++) {
                    $sum += countFloor($i + $d, $j);
                    $sum += countFloor($i + $d, $j + $d);
                    $sum += countFloor($i + $d, $j - $d);

                    $sum += countFloor($i, $j + $d);
                    $sum += countFloor($i, $j - $d);

                    $sum += countFloor($i - $d, $j);
                    $sum += countFloor($i - $d, $j + $d);
                    $sum += countFloor($i - $d, $j - $d);

                    $sum += countFloor($k + $d, $l);
                    $sum += countFloor($k + $d, $l + $d);
                    $sum += countFloor($k + $d, $l - $d);

                    $sum += countFloor($k, $l + $d);
                    $sum += countFloor($k, $l - $d);

                    $sum += countFloor($k - $d, $l);
                    $sum += countFloor($k - $d, $l + $d);
                    $sum += countFloor($k - $d, $l - $d);
                }

                $hoge = '';
            }
        }
    }
}


function countFloor($i, $j): int {
    global $maps, $h, $w, $visiteds ;

    // 範囲外
    if($i < 0 || $i >= $h || $j < 0 || $j >= $w ) {
        return 0;
    }

    // 探索済み
    if($visiteds[$i][$j] === true) {
        return 0;
    }
    $visiteds[$i][$j] = true;

    // 床
    if($maps[$i][$j] === '#') {
        return 0;
    }
    return 1;
}




















//$ans_max = PHP_INT_MIN;
//for($i1 = 0; $i1 < $h; $i1++) {
//    for($j1 = 0; $j1 < $w; $j1++) {
//        $visiteds = array_fill(0, $h, array_fill(0, $w, false));
//        if($maps[$i1][$j1] === '#') continue;
//        $ans1 = 0;
//        // 1
//        for($k = -$d; $k <= $d; $k++) {
//            for ($l = -$d; $l <= $d; $l++) {
//                if (abs($k) + abs($l) > $d || isset($maps[$i1 + $k][$j1 + $l]) === false || $visiteds[$i1 + $k][$j1 + $l] === true) {
//                    continue;
//                }
//
//                if ($maps[$i1 + $k][$j1 + $l] === '.') {
//                    $ans1++;
//                    $visiteds[$i1 + $k][$j1 + $l] = true;
//                }
//            }
//        }
//
//        // 2
//        $ans2_max = PHP_INT_MIN;
//        for($i2 = 0; $i2 < $h; $i2++) {
//            for($j2 = 0; $j2 < $w; $j2++) {
//                $visited2s = $visiteds;
//                if($maps[$i2][$j2] === '#') continue;
//
//                $ans2 = 0;
//                // 1
//                for($k = -$d; $k <= $d; $k++) {
//                    for ($l = -$d; $l <= $d; $l++) {
//                        if (abs($k) + abs($l) > $d || isset($maps[$i2 + $k][$j2 + $l]) === false || $visited2s[$i2 + $k][$j2 + $l] === true) {
//                            continue;
//                        }
//
//                        if ($maps[$i2 + $k][$j2 + $l] === '.') {
//                            $ans2++;
//                            $visited2s[$i2 + $k][$j2 + $l] = true;
//                        }
//                    }
//                }
//                $ans2_max = max($ans2_max, $ans2);
//
//                // 2
//            }
//        }
//        $ans_max = max($ans_max, $ans1 + $ans2_max);
//    }
//}
//
//echo $ans_max . PHP_EOL;
