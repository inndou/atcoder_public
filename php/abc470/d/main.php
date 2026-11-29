<?php
[$n, $q] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));

define('LEVEL', 30);
$dp = array_fill(0, LEVEL, array_fill(0, $n, null));
for ($j = 0; $j < $n; $j++) {
    $dp[0][$j] = $as[$j] - 1;
}
// 前処理
for ($i = 1; $i < LEVEL; $i++) {
    for ($j = 0; $j < $n; $j++) {
        $dp[$i][$j] = $dp[$i - 1][$dp[$i - 1][$j]];
    }
}

// クエリ処理
for($i = 0; $i < $q; $i++){
    [$x, $y] = fscanf(STDIN, "%d %d");
//    [$x, $y] = $xys[$i];
    $pos_cur = $x - 1;
    for ($j = 0; $j < LEVEL; $j++) {
        if ((($y >> $j) & 1) === 1) {
            $pos_cur = $dp[$j][$pos_cur ];
        }
    }
    echo ($pos_cur  + 1) . PHP_EOL;
}

////[$n] = fscanf(STDIN, "%d");
//[$n, $q] = fscanf(STDIN, "%d %d");
//$ps = array_map('intval', explode(' ', trim(fgets(STDIN))));
////$as = [];
////while ($stdin = trim(fgets(STDIN))) {
////	$as[] = explode(' ', $stdin);
////}
//
//$double_cnt = 0;
//for($i = 0; $i < $q; $i++) {
//    $queries = explode(' ', trim(fgets(STDIN)));
//    if($queries[0] === '1') {
//
//    } else {
//        $double_cnt++;
//    }
//}
//
//[$ps[1], $ps[3]] = [$ps[3], $ps[1]];
//
//
//define('LEVEL', 30);
//$dp = array_fill(0, LEVEL, array_fill(0, $n, null));
//for ($j = 0; $j < $n; $j++) {
//    $dp[0][$j] = $ps[$j] - 1;
//}
//// 前処理
//for ($i = 1; $i < LEVEL; $i++) {
//    for ($j = 0; $j < $n; $j++) {
//        $dp[$i][$j] = $dp[$i - 1][$dp[$i - 1][$j]];
//    }
//}
//
//// クエリ処理
//for($i = 0; $i < $n; $i++){
////    [$x, $y] = $xys[$i];
//    $x = $i;
//    $y = $double_cnt;
//    $pos_cur = $x;
//    for ($j = 0; $j < LEVEL; $j++) {
//        if ((($y >> $j) & 1) === 1) {
//            $pos_cur = $dp[$j][$pos_cur ];
//        }
//    }
//    echo ($pos_cur  + 1) . PHP_EOL;
//}