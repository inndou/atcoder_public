<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$dists = array_fill(0, $n - 2, [0, 0]);
$a_pre1 = 0;
$a_pre2 = 0;
for($i = 0; $i < $n; $i++) {
    if($i >= 2) {
        if($a_pre2 < $a_pre1 && $a_pre1  > $as[$i]) {
            $dists[$i - 2][0] = 1;
        }
        if($a_pre2 > $a_pre1 && $a_pre1  < $as[$i]) {
            $dists[$i - 2][1] = 1;
        }
    }

    $a_pre2 = $a_pre1;
    $a_pre1 = $as[$i];
}


// 尺取り
$count_1 = 0;
$count_2 = 0;
$j = 0;
$ans = 0;
$is_j_start = false;
for($i = 0; $i < $n - 2; $i++) { // 左
    if($i > 0) {
        if ($dists[$i - 1][0] === 1) $count_1--;
        if ($dists[$i - 1][1] === 1) $count_2--;
    }
    while (($count_1 === 0 || $count_2 === 0)) { // 少ない時は伸ばす
        if($is_j_start === true) {
            $j++;
        }
        $is_j_start = true;

        if($j >= $n - 2) break 2; // 大域脱出
        if($dists[$j][0] === 1) $count_1++;
        if($dists[$j][1] === 1) $count_2++;
    } // TODO $jが伸びるときにカウントされていない
    if($count_1 > 1 || $count_2 > 1) {// 長い時は縮める
        continue;
    }
    $ans++;
}

echo $ans . PHP_EOL;
