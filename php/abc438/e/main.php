<?php

[$n, $q] = fscanf(STDIN, "%d %d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

// タブリング

// $dps[0]の作成
define('LEVELS', 30);
$dps = array_fill(0, LEVELS, array_fill(0, $n, null));
$buckets = array_fill(0, LEVELS, array_fill(0, $n, null));
for ($j = 0; $j < $n; $j++) {
    $dps[0][$j] = $as[$j] - 1;
    $buckets[0][$j] = $j + 1;
}


// 前処理
for ($i = 1; $i < LEVELS; $i++) {
    for ($j = 0; $j < $n; $j++) {
        $dps[$i][$j] = $dps[$i - 1][$dps[$i - 1][$j]];
//        $buckets[$i][$j] = $buckets[$i - 1][$j] + $buckets[$i - 1][$dps[$i - 1][$j]];
        $buckets[$i][$j] = $buckets[$i - 1][$j] + $buckets[$i - 1][$dps[$i - 1][$j]];
    }
}

// クエリ処理
for($i = 0; $i < $q; $i++) {
    [$t, $b] = fscanf(STDIN, "%d %d");
    $place_cur = $b - 1;
    $ans = 0;
    for ($j = LEVELS - 1; $j >= 0; $j--) {
        if ((($t >> $j) & 1) === 1) {
            $ans += $buckets[$j][$place_cur];
            $place_cur = $dps[$j][$place_cur];
        }
    }
    echo $ans . PHP_EOL;
}