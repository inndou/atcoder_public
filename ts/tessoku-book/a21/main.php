<?php

// 標準入力から N を読み取る
[$n] = fscanf(STDIN, "%d");

$pas = [];
while ($stdin = trim(fgets(STDIN))) {
    $pas[] = array_map('intval', explode(' ', $stdin));
}

// dp 配列を (N) x (N) で用意し、すべて null で初期化（0-indexed）
$dp = [];
for ($i = 0; $i < $n; $i++) {
    $dp[$i] = array_fill(0, $n, null);
}

// 0-indexed での「dp[0][n-1] = 0」（元の dp[1][n] = 0 に相当）
$dp[0][$n - 1] = 0;

// 動的計画法（区間DP）
// ここでは区間 [l, r]（0-indexed）について、full interval は [0, n-1] が初期状態
// L = r - l を区間の「幅」とし、L = n-1 は base, それより狭い区間について下から埋めていく
for ($L = $n - 2; $L >= 0; $L--) {
    // $l の範囲は 0 ≤ l ≤ n - L - 1 となる（そうすると r = l + L ≤ n - 1 となる）
    for ($l = 0; $l <= $n - $L - 1; $l++) {
        $r = $l + $L;

        // 左端を取り除く場合のスコア（score1）
        // ※元のコードでは $l>=2 の場合に $pas[$l-2] を参照していたので、0-indexed では $l>=1 の場合に $pas[$l-1] とする
        // また、$pas の位置情報は元々1-indexedと仮定し、判定時に「-1」して0-indexedに変換
        $score_1 = 0;
        if ($l >= 1 && $l <= ($pas[$l - 1][0] - 1) && ($pas[$l - 1][0] - 1) <= $r) {
            $score_1 = $pas[$l - 1][1];
        }

        // 右端を取り除く場合のスコア（score2）
        // 元のコードでは $r <= $n - 1 のときに $pas[$r] を参照していたが、0-indexedでは full intervalの r が n-1 なので
        // r が n-1 でない場合、つまり $r <= $n - 2 のときにスコア判定を行う
        $score_2 = 0;
        if ($r <= $n - 2 && $l <= ($pas[$r][0] - 1) && ($pas[$r][0] - 1) <= $r) {
            $score_2 = $pas[$r][1];
        }

        if ($l == 0) {
            // 左端が配列の先頭なら、右端のみ取り除ける
            $dp[$l][$r] = $dp[$l][$r + 1] + $score_2;
        } elseif ($r == $n - 1) {
            // 右端が配列の最後なら、左端のみ取り除ける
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
for ($i = 0; $i < $n; $i++) {
    if ($dp[$i][$i] !== null && $dp[$i][$i] > $ans) {
        $ans = $dp[$i][$i];
    }
}

var_dump($dp);

echo $ans . PHP_EOL;
