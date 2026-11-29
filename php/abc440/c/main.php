<?php

[$t] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


for($i = 0; $i < $t; $i++) {
    [$n, $w] = fscanf(STDIN, "%d %d");
    $cs = array_map('intval', explode(' ', trim(fgets(STDIN))));
    $dists = array_fill(0, 2 * $w, 0);
    for($j = 0; $j < $n; $j++) {
        $dists[$j % ($w * 2)] += $cs[$j];
    }

    $sum = 0;
    for($j = 0; $j < $w; $j++) {
        $sum += $dists[$j];
    }
    $ans = PHP_INT_MAX;
    for($j = 0; $j < $w * 2; $j++) {
        $sum += $dists[($j + $w) % ($w * 2)];
        $sum -= $dists[$j];
        $ans = min($ans, $sum);
    }
    echo $ans . PHP_EOL;
//    print_r($dists);
}


// TODO $wが増えるごとの差分による計算(右にずらすイメージ)でブロックごとにコスト計算(複雑なイメージとなる)
//   ブロックごとのコスト計算 → (累積和) → $wが増えるごとの差分による計算(上記のコードを元に慣れる)
//   $dists[$j % ($w * 2)] += $cs[$j % ($w * 2)]; ではなく $dists[$j % ($w * 2)] += $cs[$j];

