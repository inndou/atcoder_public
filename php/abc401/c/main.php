<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $k] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$mod = pow(10, 9);
$as = array_fill(0, $n + 1, 0);
for($i = 0; $i < $k; $i++) {
    $as[$i] = 1;
}
$as[$k] = $k;

for($i = 0; $i <= $n; $i++) {
    if ($i <= $k) continue;
    $as[$i - $k - 1] ??= 0;
    $as[$i] = ($as[$i - 1] * 2 - $as[$i - $k - 1] + $mod) % $mod;
}
echo $as[$n] . PHP_EOL;




//$as = [];
//$ans = 0;
//for ($i = 0; $i < $k; $i++) {
//    $as[$i] = 1;
//    if($i < $k - 1) {
//        $ans++;
//    }
//}
//
////echo $ans . PHP_EOL;
////var_dump($as);
//$mod = pow(10, 9);
//
////for ($i = $k; $i <= pow(10, 6); $i++) {
////for ($i = $k; $i <= pow(10, 6); $i++) {
////    if($i == $k) {
////        $as[$i] = ($ans + 1) % $mod;
////    } else {
////        if($as[$i - 1] * 2 < $as[$i - $k - 1]) {
////            $as[$i] = ($as[$i - 1] * 2 + $mod - $as[$i - $k - 1]) % $mod;
////        } else {
////            $as[$i] = ($as[$i - 1] * 2 - $as[$i - $k - 1]) % $mod;
////        }
////    }
////}
//for ($i = $k; $i <= pow(10, 6); $i++) {
//    if($i == $k) {
//        $as[$i] = ($ans + 1);
//    } else {
//        $as[$i] = ($as[$i - 1] * 2 + $mod - $as[$i - $k - 1]);
//    }
//    $as[$i] %= $mod;
//}
//
//echo $as[$n] . PHP_EOL;
