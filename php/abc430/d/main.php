<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$xs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$x_index_dists = [];
$index_x_sorteds = array_merge([0], $xs);
sort($index_x_sorteds);
$x_index_sorteds = array_flip($index_x_sorteds);
$bit = str_repeat('0', $n + 1);
$bit_rev = $bit;
$bit[$n] = '1';
$bit_rev[0] = '1';
$ans = 0;
for($i = 0; $i < $n; $i++) {
    $x = $xs[$i];
    $x_index = $x_index_sorteds[$x];
    $x_index_rev = $n - $x_index;

    // 左
    $diff = 0;
    $gmp_bit_rev = gmp_init($bit_rev, 2);
    $result = gmp_scan1($gmp_bit_rev, $x_index_rev);
    $left_dist = PHP_INT_MAX;
    if ($result > 0) {
        $left = $index_x_sorteds[$n - $result];
        $left_dist = $x - $left;
        if(isset($x_index_dists[$n - $result])) {
            $diff += $x_index_dists[$n - $result];
        }
        $x_index_dists[$n - $result] = $left_dist;
    }

    // 右
    $gmp_bit = gmp_init($bit, 2);
    $result = gmp_scan1($gmp_bit, $x_index);
    $right_dist = PHP_INT_MAX;
    if ($result > 0) {
        $right = $index_x_sorteds[$result];
        $right_dist = $right - $x;
        if(isset($x_index_dists[$result])) {
            $diff += $x_index_dists[$result];
        }
        $x_index_dists[$result] = $right_dist;
    }


    $ans += min($left_dist, $right_dist);
    if(isset($x_index_dists[$x_index])) {
        $diff += $x_index_dists[$x_index];
    }
    $x_index_dists[$x_index] = min($left_dist, $right_dist);
    if ($left_dist !== PHP_INT_MAX) $ans += $left_dist;
    if ($right_dist !== PHP_INT_MAX) $ans += $right_dist;

    $ans -= $diff;

    echo $ans . PHP_EOL;

    $bit[$x_index_rev] = '1';
    $bit_rev[$x_index] = '1';
}



