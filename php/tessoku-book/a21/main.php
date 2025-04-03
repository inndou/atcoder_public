<?php

//[$n] = fscanf(stdin, "%d");
////[$n, $m] = fscanf(stdin, "%d %d");
////$as = explode(' ', trim(fgets(stdin)));
////$as = [];
//

// 標準入力から N を読み取る
[$n] = fscanf(STDIN, "%d");

$pas = [];
while ($stdin = trim(fgets(STDIN))) {
    $pas[] = array_map('intval', explode(' ', $stdin));
}

//// P, A 配列を読み取る (1-indexed)
//$P = array_fill(0, $n + 1, null);
//$A = array_fill(0, $n + 1, null);
//for ($i = 1; $i <= $n; $i++) {
//    fscanf(STDIN, "%d %d", $P[$i], $A[$i]);
//}

// dp 配列を (N+1) x (N+1) で用意し、すべて null で初期化
$dp = [];
for ($i = 0; $i <= $n; $i++) {
    $dp[$i] = array_fill(0, $n + 1, null);
}

// Pythonでの「dp[1][N] = 0」に相当
$dp[1][$n] = 0;

// 動的計画法
for ($length = $n - 1; $length >= 1; $length--) {
    for ($l = 1; $l <= $n - $length + 1; $l++) {
        $r = $l + $length - 1;

        $score_1 = 0;
        if ($l >= 2 && $l <= $pas[$l - 2][0] && $pas[$l - 2][0] <= $r) {
            $score_1 = $pas[$l - 2][1];
        }

        $score_2 = 0;
        if ($r <= $n - 1 && $l <= $pas[$r][0] && $pas[$r][0] <= $r) {
            $score_2 = $pas[$r][1];
        }

        if ($l == 1) {
            $dp[$l][$r] = $dp[$l][$r + 1] + $score_2;
        } elseif ($r == $n) {
            $dp[$l][$r] = $dp[$l - 1][$r] + $score_1;
        } else {
            $dp[$l][$r] = max(
                $dp[$l - 1][$r] + $score_1,
                $dp[$l][$r + 1] + $score_2
            );
        }
    }
}

$ans = 0;
for ($i = 1; $i <= $n; $i++) {
    if ($dp[$i][$i] !== null && $dp[$i][$i] > $ans) {
        $ans = $dp[$i][$i];
    }
}

echo $ans . PHP_EOL;







