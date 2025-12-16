<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$ps = array_map('intval', explode(' ', trim(fgets(STDIN))));
$ps = array_reverse($ps);

$dps = array_fill(0, $n + 1, array_fill(0, $n + 1, PHP_INT_MIN));
$dps[0][0] = 0;

//$muls = array_fill(0, $n + 1, 0);
//for($i = 1; $i <= $n; $i++) {
//    $muls[$i] = $ps[$i];
//}

for($i = 1; $i <= $n; $i++) { // $p のループ
    $mul = 1;
    for($j = 0; $j < $n; $j++) { // 文字数のループ
        $p = $ps[$i - 1];
        // 追加あり
        if ($dps[$i - 1][$j] !== PHP_INT_MIN) {
            $dps[$i][$j + 1] = max($dps[$i][$j + 1], $dps[$i - 1][$j] + $p * $mul);
        }
        // 追加なし
        if ($dps[$i - 1][$j] !== PHP_INT_MIN) {
            $dps[$i][$j] = max($dps[$i][$j], $dps[$i - 1][$j]);
        }

        $mul *= 0.9;
    }
}

//print_r($dps);

$ans = PHP_INT_MIN;
$mul = 1;
$mul_sum = 0;
for($i = 1; $i <= $n; $i++) {
    $mul_sum += $mul;
    $score = $dps[$n][$i] / ($mul_sum) - 1200 / sqrt($i);
    $ans = max($ans, $score);
    $mul *= 0.9;
}

echo $ans . PHP_EOL;
























//sort($ps); // TODO 並び順は固定
//$ps_arranges = array_fill(0, $n, 0);
//for($i = 0; $i < $n; $i++) {
//    $ps_arranges[$i] = $ps[$i] * (0.9 ** ($n - $i - 1));
//}

//$ans = PHP_INT_MIN;
//$numerator = 0;
//$denominator = 0;
//for($k = 1; $k < $n; $k++) {
//    // TODO 毎回談策だと間に合わない？
//    $numerator += $ps[$n - $k] * (0.9 ** ($k - 1));
//    $denominator += (0.9 ** ($k - 1));
//    $minus = 1200 / sqrt($k);
//    $ans = max($ans, $numerator / $denominator - $minus);
//}
//echo $ans . PHP_EOL;
//
//function dfs(int $index, int $count, $numerator) {
//    global $ps, $n, $num_in_shop_max, $numerator_max;
//
//    // 再帰完了条件
//    if($index === $n) { // 全部探索
//        return;
//    }
//    if($count === $num_in_shop_max) { // $k個追加
//        $numerator_max = max($numerator_max, $numerator);
//        return;
//    }
//
//    dfs($index, $count, $numerator); // 追加なし
//    dfs($index, $count + 1, $numerator); // 追加あり
//
//}

// TODO $dp[$n][$k] に対する$numeratorの$dpが必要
/*
 * サンプル1
 * 1000 600 1200 から 2つ
 * 0.9×1000+1.0×1200
 * 0.9**2×1000+0.9*600+1.0×1200 3つの場合、このようになるので注意
 * サンプル2
 * 600 1000 1200 から 3つ
 * 0.9**2x600+0.9×1000+1.0×1200
 */





