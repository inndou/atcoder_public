<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $x] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
$vass = [];
while ($stdin = trim(fgets(STDIN))) {
	$vacs[] = array_map('intval', explode(' ', $stdin));
}

$n_bit = 1 << $n;
$dp = array_fill(0, $n_bit, array_fill(0, $n, [PHP_INT_MAX, PHP_INT_MAX, PHP_INT_MAX]));
$dp[0][0] = [0, 0, 0];

for($i = 0; $i < $n_bit; $i++) {
    for($j = 0; $j < $n; $j++) {
        if((($i << $j) & 1) === 1) { // あり
            continue;
        } else { // なし
            $dp[$i |  1 << $j][$j][0] = min($dp[$i | 1 << $j][$j][0], $dp[$i][$j][0] + 1); // 0
            $dp[$i |  1 << $j][$j][1] = min($dp[$i | 1 << $j][$j][1], $dp[$i][$j][1] + 1); // 0
            $dp[$i |  1 << $j][$j][2] = min($dp[$i | 1 << $j][$j][2], $dp[$i][$j][2] + 1); // 0
        }
    }
}

$hoge = '';
