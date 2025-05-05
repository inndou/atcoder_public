<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$as = [];
for($i = 0; $i < $m; $i++) {
    $kas = array_map('intval', explode(' ', trim(fgets(STDIN))));
    $as[] = array_slice($kas, 1);
}

$bs = array_map('intval', explode(' ', trim(fgets(STDIN))));
$bs = array_flip($bs);

$a_max_dists = array_fill(0, $n, 0);
foreach($as as $as_values) {
    $a_max = PHP_INT_MIN;
    foreach($as_values as $a) {
        $a_max = max($a_max, $bs[$a]);
    }
    $a_max_dists[$a_max]++;
}


$sum = 0;
foreach ($a_max_dists as $a_max_dist) {
    $sum += $a_max_dist;
    echo $sum . PHP_EOL;
}
















//$as = [];
//for($i = 0; $i < $m; $i++) {
//    $ka_tmps = explode(' ', trim(fgets(STDIN)));
//    $k = $ka_tmps[0];
//    for($j = 1; $j <= $k; $j++) {
//       $as[$i][$j - 1] = $ka_tmps[$j];
//    }
//}
//$bs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$bs = array_flip($bs);
//
//$eat_maxes = [];
//foreach($as as $a_values) {
//    $eat_max = PHP_INT_MIN;
//    foreach($a_values as $a) {
//        $eat_max = max($eat_max, $bs[$a]);
//    }
//
//    $eat_maxes[] = $eat_max;
//}
//
//$cums = [];
//$cums = array_fill(0, $n, 0);
//foreach ($eat_maxes as $eat_max) {
//    $cums[$eat_max]++;
//}
//
//$ans = 0;
//foreach($cums as $cum) {
//    $ans += $cum;
//    echo $ans . PHP_EOL;
//}


//$kas = [];
//for($i = 0; $i < $m; $i++) {
//    $ka_tmps = explode(' ', trim(fgets(STDIN)));
//    $k = $ka_tmps[0];
//    for($j = 1; $j <= $k; $j++) {
//        $kas['has' . $i][$ka_tmps[$j]] = true;
//    }
//}
//
//
//$is_not_ok_set = [];
//$bs = explode(' ', trim(fgets(STDIN)));
//for($i = 0; $i < $n; $i++) {
//    $is_not_ok_set['has' . $bs[$i]] = true;
//}
//$ans = 0;
//foreach ($bs as $b) {
//    unset($is_not_ok_set['has' . $b]);
//    foreach ($kas as $key => $a_values) {
//        $is_ok = true;
//        foreach ($a_values as $a => $book) {
//            if (isset($is_not_ok_set['has'. $a]) === true) {
//                $is_ok = false;
//                break;
//            }
//        }
//        if($is_ok === true) {
//            $ans++;
//            unset($kas[$key]);
//        }
//    }
//    echo $ans . PHP_EOL;
//}
//
//
//
//
