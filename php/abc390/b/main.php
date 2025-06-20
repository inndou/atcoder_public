<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


for($i = 0; $i < $n - 2; $i++) {
    if($as[$i] * $as[$i + 2] != $as[$i + 1] * $as[$i + 1]) {
        echo 'No' . PHP_EOL;
        exit;
    }
}
echo 'Yes' . PHP_EOL;



//for($i = 2; $i < $n; $i++) {
//    if($as[$i] * $as[$i - 2] !== pow($as[$i - 1], 2)) {
//        echo 'No' . PHP_EOL;
//        exit;
//    }
//}
//
////$value_pre = $dists[0];
////for($i = 1; $i < count($dists); $i++) {
////    if(gmp_strval($value_pre) != gmp_strval($dists[$i])) {
////        echo 'No' . PHP_EOL;
////        exit;
////    }
////}
//
//echo 'Yes' . PHP_EOL;