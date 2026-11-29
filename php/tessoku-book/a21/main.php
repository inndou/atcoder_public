<?php

//[$n] = fscanf(stdin, "%d");
////[$n, $m] = fscanf(stdin, "%d %d");
////$as = explode(' ', trim(fgets(stdin)));
////$as = [];
//

[$n] = fscanf(STDIN, "%d");

$pas = [];
for($i = 0; $i < $n; $i++){
    $stdin = trim(fgets(STDIN));
    [$p, $a] = array_map('intval', explode(' ', $stdin));
    $p--;
    $pas[$i] =  [$p, $a];
}


$dps = array_fill(0, $n, array_fill(0, $n, PHP_INT_MIN));
$dps[0][$n - 1] = 0;
//cf. 単純なfor文2つの場合、左右右のようなパターンができる(左右左のようなパターンができない)
//cf. 2少ない長さで、実際には1少ない状態から開始
for ($length = $n - 2; $length >= 0; $length--) {
    for ($l = 0; $l < $n - $length; $l++) {
        $r = $l + $length;

        $score_1 = 0;
        // 右が中央にあるのに左を操作
        if ($l >= 1 && $l <= $pas[$l - 1][0] && $pas[$l - 1][0] <= $r) {
            $score_1 = $pas[$l - 1][1];
        }

        $score_2 = 0;
        if ($r <= $n - 2 && $l <= $pas[$r + 1][0] && $pas[$r + 1][0] <= $r) {
            $score_2 = $pas[$r + 1][1];
        }
        // 同時に得点を得ることあり

        if ($l == 0) {
            $dps[$l][$r] = $dps[$l][$r + 1] + $score_2;
        } elseif ($r == $n - 1) {
            $dps[$l][$r] = $dps[$l - 1][$r] + $score_1;
        } else {
            $dps[$l][$r] = max(
                $dps[$l - 1][$r] + $score_1,
                $dps[$l][$r + 1] + $score_2
            );
        }
    }
}

$ans = 0;
for ($i = 0; $i < $n; $i++) $ans = max($ans, $dps[$i][$i]);
echo $ans . PHP_EOL;







$dps = array_fill(0, $n, array_fill(0, $n, PHP_INT_MIN));
$dps[0][$n - 1] = 0;
for($length = $n - 2; $length >= 0; $length--){
    for($left = 0; $left <= $n - $length - 1; $left++) {
        $right = $left + $length;

        if ($left - 1 >= 0) {
            $score = 0;
            if (isset($pas[$left - 1]) && $left <= $pas[$left - 1][0] && $pas[$left - 1][0] <= $right) {
                $score = $pas[$left - 1][1];
            }
            $dps[$left][$right] = max($dps[$left][$right], $dps[$left - 1][$right] + $score);
        }
        if ($right + 1 <= $n - 1) {
            $score = 0;
            if (isset($pas[$right + 1]) && $left <= $pas[$right + 1][0] && $pas[$right + 1][0] <= $right) {
                $score = $pas[$right + 1][1];
            }
            $dps[$left][$right] = max($dps[$left][$right], $dps[$left][$right + 1] + $score);
        }
    }
}
$ans = 0;
for ($i = 0; $i < $n; $i++) $ans = max($ans, $dps[$i][$i]);
echo $ans . PHP_EOL;


//
//
//// P, A 配列を読み取る (1-indexed)
//$P = array_fill(0, $n + 1, null);
//$A = array_fill(0, $n + 1, null);
//for ($i = 1; $i <= $n; $i++) {
//    fscanf(STDIN, "%d %d", $P[$i], $A[$i]);
//}
//
//// dp 配列を (N+1) x (N+1) で用意し、すべて null で初期化
//$dp = [];
//for ($i = 0; $i <= $n; $i++) {
//    $dp[$i] = array_fill(0, $n + 1, null);
//}
//
//// Pythonでの「dp[1][N] = 0」に相当
//$dp[1][$n] = 0;
//
//// 動的計画法
//for ($length = $n - 1; $length >= 1; $length--) {
//    for ($l = 1; $l <= $n - $length + 1; $l++) {
//        $r = $l + $length - 1;
//
//        $score_1 = 0;
//        if ($l >= 2 && $l <= $pas[$l - 2][0] && $pas[$l - 2][0] <= $r) {
//            $score_1 = $pas[$l - 2][1];
//        }
//
//        $score_2 = 0;
//        if ($r <= $n - 1 && $l <= $pas[$r][0] && $pas[$r][0] <= $r) {
//            $score_2 = $pas[$r][1];
//        }
//
//        if ($l == 1) {
//            $dp[$l][$r] = $dp[$l][$r + 1] + $score_2;
//        } elseif ($r == $n) {
//            $dp[$l][$r] = $dp[$l - 1][$r] + $score_1;
//        } else {
//            $dp[$l][$r] = max(
//                $dp[$l - 1][$r] + $score_1,
//                $dp[$l][$r + 1] + $score_2
//            );
//        }
//    }
//}
//
//$ans = 0;
//for ($i = 1; $i <= $n; $i++) {
//    if ($dp[$i][$i] !== null && $dp[$i][$i] > $ans) {
//        $ans = $dp[$i][$i];
//    }
//}
//
//echo $ans . PHP_EOL;







