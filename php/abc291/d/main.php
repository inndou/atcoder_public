<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];

$mod = 998244353;

$stdin = trim(fgets(STDIN));
[$a_pre, $b_pre] = array_map('intval', explode(' ', $stdin));
$dp = array_fill(0, $n, array_fill(0, 2, 0));
$dp[0][0] = 1; // $a
$dp[0][1] = 1; // $b

for($i = 1; $i < $n; $i++) {
    $stdin = trim(fgets(STDIN));
	[$a_cur, $b_cur] = array_map('intval', explode(' ', $stdin));

    // 表表
    if($a_pre !== $a_cur) {
        $dp[$i][0] += $dp[$i - 1][0] % $mod;
    }

    // 表裏
    if($a_pre !== $b_cur) {
        $dp[$i][1] += $dp[$i - 1][0] % $mod;
    }

    // 裏表
    if($b_pre !== $a_cur) {
        $dp[$i][0] += $dp[$i - 1][1] % $mod;
    }
    // 裏裏
    if($b_pre !== $b_cur) {
        $dp[$i][1] += $dp[$i - 1][1] % $mod;
    }

    $a_pre = $a_cur;
    $b_pre = $b_cur;
}

echo ($dp[$n - 1][0] + $dp[$n - 1][1]) % $mod . PHP_EOL;
