<?php

//[$n] = fscanf(STDIN, "%d");
[$l, $r, $d, $u] = fscanf(STDIN, "%d %d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$sum = 0;
if($d >= 0) {
    if ($l >= 0) {
        $sum += calcFull($u, $d, $r, $l);
    } elseif ($r <= 0) {
        $sum += calcFull($u, $d, -$l, -$r);
    } else {
        $sum += calcFull($u, $d, $r, 1);
        $sum += calcFull($u, $d, -$l, 1);
    }
} else if($u <= 0) {
    if ($l >= 0) {
        $sum += calcFull(-$d, -$u, $r, $l);
    } elseif ($r <= 0) {
        $sum += calcFull(-$d, -$u, -$l, -$r);
    } else {
        $sum += calcFull(-$d, -$u, $r, 1);
        $sum += calcFull(-$d, -$u, -$l, 1);
    }
} else {
    if ($l >= 0) {
        $sum += calcFull($u, 1, $r, $l);
        $sum += calcFull(-$d, 1, $r, $l);
    } elseif ($r <= 0) {
        $sum += calcFull($u, 1, -$l, -$r);
        $sum += calcFull(-$d, 1, -$l, -$r);
    } else {
        $sum += calcFull($u, 1, $r, 1);
        $sum += calcFull($u, 1, -$l, 1);
        $sum += calcFull(-$d, 1, $r, 1);
        $sum += calcFull(-$d, 1, -$l, 1);
    }
}
if($l <= 0 && $r >= 0) { // 縦
    if($d >= 0) {
        $sum += intdiv($u + 2, 2) - intdiv($d + 1, 2);
    } else if($u <= 0) {
        $sum += intdiv(-$d + 2, 2) - intdiv(-$u + 1, 2);
    } else {
        $sum += intdiv($u + 2, 2) + intdiv(-$d + 2, 2) - 1;
    }
}
if($d <= 0 && $u >= 0) { // 横
    if($l >= 0) {
        $sum += intdiv($r + 2, 2) - intdiv($l + 1, 2);
    } else if($r <= 0) {
        $sum += intdiv(-$l + 2, 2) - intdiv(-$r + 1, 2);
    } else {
        $sum += intdiv($r + 2, 2) + intdiv(-$l + 2, 2) - 1;
    }
}
if($l <= 0 && $r >= 0 && $d <= 0 && $u >= 0) {
    $sum -= 1;
}

echo $sum . PHP_EOL;


// 閉区間
//echo calcFull(3, 1, 3, 1) . PHP_EOL;
//echo calcFull(3, 2, 3, 2) . PHP_EOL;
//echo calcFull(3, 3, 3, 3) . PHP_EOL;

function calcFull($u, $d, $r, $l) {
    $sum = 0;
    $sum += calc($u, $r);
    if($d > 1) {
        $sum -= calc($d - 1, $r);
    }
    if($l > 1) {
        $sum -= calc($u, $l - 1);
    }
    if($d > 1 && $l > 1) {
        $sum += calc($d - 1, $l - 1);
    }
    return $sum;
}

//echo calc(1, 1) . PHP_EOL;
//echo calc(1, 2) . PHP_EOL;
//echo calc(2, 1) . PHP_EOL;
//echo calc(2, 2) . PHP_EOL;
//echo calc(3, 3) . PHP_EOL;
//echo calc(4, 3) . PHP_EOL;
//echo calc(3, 4) . PHP_EOL;
//echo calc(3, 5) . PHP_EOL;
//echo calc(5, 3) . PHP_EOL;
//echo calc(5, 5) . PHP_EOL;


function calc(int $y_max, int $x_max): int {
    if ($y_max <= 0 || $x_max <= 0) {
        return 0;
    }

    $sum = 0;
    for ($y = 1; $y <= $y_max; $y++) {
        if ($y <= $x_max) {
            if ($y % 2 === 0) {
                // x < y は全部黒、x >= y は偶数 x が黒
                $sum += ($y - 1) + (intdiv($x_max, 2) - intdiv($y - 1, 2));
            } else {
                // x < y は全部白、x >= y は偶数 x が黒
                $sum += intdiv($x_max, 2) - intdiv($y - 1, 2);
            }
        } else {
            // このとき全て x < y
            if ($y % 2 === 0) {
                $sum += $x_max;
            }
        }
    }
    return $sum;
}


// TODO 第一象限 のcalc 正方形 + 長方形
//  - いつものcalc - calc - calc + calc
//    - 第二象限以降も同様
//      - x軸y軸の修正
// TODO 偶数の列のみを-10**6 ~ 10**6 の範囲で判断
//   - 縦横別個で重なりの部分のみを考える
