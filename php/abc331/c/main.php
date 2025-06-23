<?php

// MEMO 二分探索では解いたことあり
// TODO 6/7 o
// TODO 6/23 o


[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}
$as_tmp = $as;
arsort($as);

$key_values = [];
$sum = 0;
$a_pre = '';
foreach($as as $a) {
    if($a !== $a_pre) {
        $key_values[$a] = $sum;
    }
    $sum += $a;
    $a_pre = $a;
}

$anss = [];
foreach($as_tmp as $a) {
    $anss[] = $key_values[$a];
}
echo implode(' ', $anss) . PHP_EOL;















//$a_max = max($as);

//
//$num_sums = [];
//foreach ($as as $a) {
//    $num_sums[$a] ??= 0;
//    $num_sums[$a]++;
//}
//
//$num_sum_cums = array_fill(0, $a_max + 1, 0);
//for($i = $a_max - 1; $i >= 0; $i--) {
//    if(isset($num_sums[$i + 1])) {
//        $num_sum_cums[$i] += $num_sum_cums[$i + 1] + $num_sums[$i + 1] * ($i + 1);
//    } else {
//        $num_sum_cums[$i] += $num_sum_cums[$i + 1];
//    }
//}
//
//$anss = [];
//foreach ($as as $a) {
//    $anss[] = $num_sum_cums[$a];
//}
//echo implode(' ', $anss) . PHP_EOL;
//
//
////$a_origins = $as;
////asort($as);
////
////$keys = array_keys($as);
////$values = array_values($as);
////
////$cums = array_fill(0, $n + 1, 0);
////$value_subs = array_fill(0, $n + 1, 0);
////$value_pre = -1;
////for($i = $n - 1; $i >= 0; $i--) {
////    if($values[$i] === $value_pre) {
////        $value_subs[$i] += $value_subs[$i + 1] + $values[$i];
////        $cums[$i] += $cums[$i + 1];
////    } else {
////        $value_subs[$i] = $values[$i];
////        $cums[$i] += $cums[$i + 1] + $value_subs[$i + 1];
////    }
////
////    $value_pre = $values[$i];
////}
////
////$key_flips = array_flip($keys);
////ksort($key_flips);
////$anss = [];
////for($i = 0; $i < $n; $i++) {
////    $anss[] = $cums[$key_flips[$i]];
////}
////echo implode(' ', $anss) . PHP_EOL;
////
////
//////foreach ($a_origins as $a) {
//////    $ok = -1;
//////    $ng = $n;
//////    while ($ng - $ok > 1) {
//////        $mid = intdiv($ng + $ok, 2);
//////        if ($values[$mid] <= $a) {
//////            $ok = $mid;
//////        } else {
//////            $ng = $mid;
//////        }
//////    }
//////
//////    $ok++;
//////
//////    $anss[] = $cums[$ok];
//////}
////// echo implode(' ', $anss) . PHP_EOL;
////
////
