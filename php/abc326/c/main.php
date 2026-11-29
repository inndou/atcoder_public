<?php

// [$n] = fscanf(STDIN, "%d %d");
 [$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

sort($as);

$j = 1;
$ans = 0;
for ($i = 0; $i < $n; $i++) {
    while($j < $n && $as[$j] - $as[$i] < $m) {
        $j++;
    }

    if($j > $i) {
        $ans = max($j - $i, $ans);
    } else {
        $j++;
    }
}
echo $ans . PHP_EOL;



////$value_nums = [];
////for($value = 0; $value < count($as); $value++) {
////    $value_nums[$value] ??= 0;
////    $value_nums[$value]++;
////}
//sort($as);
//
//
//$ans = 0;
//$j = 1;
//for ($i = 0; $i < $n; $i++) {
//    while ($j < $n && $as[$j] - $as[$i] < $m) {
//        $j++;
//    }
//
//    if($j > $i) {
//        $ans = max($ans, $j - $i);
//    } else {
//        $j++;
//    }
//}
//echo $ans . PHP_EOL;
//
//
//
////$l = bisecleft($x, $as);
////
////
////function bysecLeft($x, &$as) {
////    $ok = -1;
////    $ng = count($as);
////    while ($ng - $ok > 1) {
////        $mid = intdiv($ok + $ng, 2);
////        if($as[$mid] < $x) {
////            $ok = $mid;
////        } else {
////            $ng = $mid;
////        }
////    }
////    return $ok + 1;
////}
////function bysecRight($x, &$as) {
////    $ok = -1;
////    $ng = count($as);
////    while ($ng - $ok > 1) {
////        $mid = intdiv($ok + $ng, 2);
////        if($as[$mid] <= $x) {
////            $ok = $mid;
////        } else {
////            $ng = $mid;
////        }
////    }
////    return $ok + 1;
////}

// TODO 20251128 python 二分探索はシンプル

