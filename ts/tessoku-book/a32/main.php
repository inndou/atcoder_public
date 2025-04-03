<?php
// 入力を受け取る
fscanf(STDIN, "%d %d %d", $n, $a, $b);

// 配列 dp を定義（dp[x]=true のとき勝ち、false のとき負け）
$dps = array_fill(0, $n + 1, false);

// 勝者を計算する
for ($i = 0; $i <= $n; $i++) {
    if ($i >= $a && $dps[$i - $a] === false) {
        $dps[$i] = true;
    } elseif ($i >= $b && $dps[$i - $b] === false) {
        $dps[$i] = true;
    } else {
        $dps[$i] = false;
    }
}

// 出力
echo ($dps[$n] === true) ? "First" : "Second";
echo PHP_EOL;
?>