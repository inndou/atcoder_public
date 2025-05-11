<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $x] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
while ($stdin = trim(fgets(STDIN))) {
	$scps[] = explode(' ', $stdin);
}


// DP テーブルの準備
// ビットマスクの最大値：2^N 通り
$maxBit = 1 << $n;
// マネーの最大インデックス（Python と同じく 0…5000）
$maxMoney = 5001;

// dp[bitmask][money] を 0.0 で初期化
$dp = [];
for ($bit = 0; $bit < $maxBit; ++$bit) {
    $dp[$bit] = array_fill(0, $maxMoney, 0.0);
}

// DP 計算
// 残金 money のとき
for ($money = 0; $money <= $x; ++$money) {
    // bitmask が示す「解いた問題の状態」
    for ($bit = 0; $bit < $maxBit; ++$bit) {
        // 各問題 i を試みる
        for ($i = 0; $i < $n; ++$i) {
            [$s, $c, $p] = $scps[$i];

            // コストが足りない場合はスキップ
            if ($money - $c < 0) {
                continue;
            }
            // すでに解いている問題はスキップ
            if (($bit & (1 << $i)) === (1 << $i)) {
                continue;
            }

            // 問題 i を解いた場合の期待値
            $solved_case = $dp[$bit | (1 << $i)][$money - $c];
            // 問題 i を解けなかった場合の期待値
            $unsolved_case = $dp[$bit][$money - $c];

            // 確率を考慮した期待値
            $expectation = (
                ($solved_case + $s) * ($p / 100.0)
                + $unsolved_case * ((100.0 - $p) / 100.0)
            );

            // 最大値で更新
            if ($expectation > $dp[$bit][$money]) {
                $dp[$bit][$money] = $expectation;
            }
        }
    }
}

// 最終的な答えを出力 (ビットマスク 0, 残金 X の期待値)
echo $dp[0][$x] . "\n";




//$dps = array_fill(0, $n + 1, array_fill(0, (1 << $n), 0));
//// money conv expected
////$dps = array_fill(0, (1 << $n), array_fill(0, $n + 1, 0));
//
//$expected_max = PHP_INT_MIN;
//for ($j = 0; $j <= $x ; $j++) {
//    for ($i = 1; $i < (1 << $n); $i++) {
//        $expected = 0;
//        $c_sum = 0;
//        [$s, $c, $p] = $scps[$j];
//        if(((($i << $j)) & 1) === 1
//            && $j + $c <= $x
//        ) {
//            $expected += $s * $p / 100;
//            // 成功
//            $dps[$j + $c][$i | $j] = max($dps[$j + $c][$i | $j], $dps[$j][$i] + $expected);
//            // 失敗
//            $dps[$j + $c][$i] = max($dps[$j + $c][$i], $dps[$j][$i] + $expected);
////            $dps[$i | $j][$j + $c] = max($dps[$i | $j][$j + $c], $dps[$i][$j] + $expected);
////            $expected_max = max($expected_max, $dps[$i | $j][$j + $c]);
//        }
//    }
//}
//$hoge = '';