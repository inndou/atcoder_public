<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}
//$ans2s = [];
//for($i = 0; $i < $n; $i++) {
//    $ans2s[] = $as[$i];
//}
//
//echo implode(' ', $ans2s) . PHP_EOL;

$a_nexts = [];
for($i = 0; $i < $n; $i++) {
    $pos = $i;
    for($j = 0; $j < 10; $j++) {
        $pos = $as[$pos] - 1;
    }
    $a_nexts[] = $pos + 1;
}

$ans = [];
for($i = 0; $i < $n; $i++) {
    $pos = $i;
    for ($j = 0; $j < 100; $j++) {
        $pos = $a_nexts[$pos] - 1;
    }
    $ans[] = $pos + 1;
}
echo implode(' ', $ans) . PHP_EOL;


//define('LEVEL', 30);
//$dp = array_fill(0, LEVEL, array_fill(0, $n, null));
//for ($j = 0; $j < $n; $j++) {
//    $dp[0][$j] = $as[$j] - 1;
//}
//// 前処理
//for ($i = 1; $i < LEVEL; $i++) {
//    for ($j = 0; $j < $n; $j++) {
//        $dp[$i][$j] = $dp[$i - 1][$dp[$i - 1][$j]];
//    }
//}
//
//// クエリ処理
//for($i = 0; $i < $q; $i++){
//    [$x, $y] = $xys[$i];
//    $pos_cur = $x - 1;
//    for ($j = 0; $j < LEVEL; $j++) {
//        if ((($y >> $i) & 1) === 1) {
//            $pos_cur = $dp[$i][$pos_cur ];
//        }
//    }
//    echo ($pos_cur  + 1) . PHP_EOL;
//}