<?php

[$n] = fscanf(STDIN, "%d");

$as = [];
for($i = 0; $i < $n; $i++) {
    for($j = 0; $j < $n; $j++) {
        $stdin = trim(fgets(STDIN));
        $as[$i][$j]= array_map('intval', explode(' ', $stdin));
    }
}

$cums = array_fill(0, $n + 1, array_fill(0, $n + 1, array_fill(0, $n + 1, 0)));
for($i = 1; $i < $n + 1; $i++) {
    for($j = 1; $j < $n + 1; $j++) {
        for ($k = 1; $k < $n + 1; $k++) {
            $cums[$i][$j][$k] =
                $cums[$i - 1][$j][$k]
                + $cums[$i][$j - 1][$k]
                + $cums[$i][$j][$k - 1]
                - $cums[$i - 1][$j - 1][$k]
                - $cums[$i - 1][$j][$k - 1]
                - $cums[$i][$j - 1][$k - 1]
                + $cums[$i - 1][$j - 1][$k - 1]
                + $as[$i - 1][$j - 1][$k - 1];
        }
    }
}

[$q] = fscanf(STDIN, "%d");
for($i = 0; $i < $q; $i++) {
    [$lx, $rx, $ly, $ry, $lz, $rz] = fscanf(STDIN, "%d %d %d %d %d %d");

    $ans = $cums[$rx][$ry][$rz]
        - $cums[$lx - 1][$ry][$rz]
        - $cums[$rx][$ly - 1][$rz]
        - $cums[$rx][$ry][$lz - 1]
        + $cums[$lx - 1][$ly - 1][$rz]
        + $cums[$rx][$ly - 1][$lz - 1]
        + $cums[$lx - 1][$ry][$lz - 1]
        - $cums[$lx - 1][$ly - 1][$lz - 1];
    echo $ans . PHP_EOL;
}
















////[$n, $m] = fscanf(STDIN, "%d %d");
////$as = explode(' ', trim(fgets(STDIN)));
//$as = array_fill(0, $n, array_fill(0, $n, []));
//for ($i = 0; $i < $n; $i++) {
//    for ($j = 0; $j < $n; $j++) {
////        for ($k = 1; $k <= $n; $k++) {
////        }
//        $stdin = trim(fgets(STDIN));
//        $a_tmps = array_map('intval', explode(' ', $stdin));
//        $as[$i][$j] = $a_tmps;
//    }
//}
//
//
//$cums = array_fill(0, $n + 1, array_fill(0, $n + 1, array_fill(0, $n + 1, 0)));
//
//for ($i = 1; $i <= $n; $i++) {
//    for ($j = 1; $j <= $n; $j++) {
//        for ($k = 1; $k <= $n; $k++) {
//            $cums[$i][$j][$k] =
//                $cums[$i-1][$j][$k]
//                + $cums[$i][$j-1][$k]
//                + $cums[$i][$j][$k-1]
//                - $cums[$i-1][$j-1][$k]
//                - $cums[$i-1][$j][$k-1]
//                - $cums[$i][$j-1][$k-1]
//                + $cums[$i-1][$j-1][$k-1]
//                + $as[$i-1][$j-1][$k-1]; // 元の配列は0始まりと仮定
//        }
//    }
//}
//
//[$q] = fscanf(STDIN, "%d");
//
//for ($i = 0; $i < $q; $i++) {
//    [$lx, $rx, $ly, $ry, $lz, $rz] = fscanf(STDIN, "%d %d %d %d %d %d");
////    $lx--;
////    $rx--;
////    $ly--;
////    $ry--;
////    $lz--;
////    $rz--;
//
//    $ans = $cums[$rx][$ry][$rz]
//    - $cums[$lx - 1][$ry][$rz]
//    - $cums[$rx][$ly - 1][$rz]
//    - $cums[$rx][$ry][$lz - 1]
//    + $cums[$lx - 1][$ly - 1][$rz]
//    + $cums[$lx - 1][$ry][$lz - 1]
//    + $cums[$rx][$ly - 1][$lz - 1]
//    - $cums[$lx - 1][$ly - 1][$lz - 1];
//    echo $ans . PHP_EOL;
//}
//
//
//
//
//
//
//
//
//
//
//
////$count_1st = 0;
////$count_2nd = 0;
////for($i = 0; $i < $n * $n; $i++) {
////	$stdin = trim(fgets(STDIN));
////	$as[$count_1st][$count_2nd] = array_map('intval', explode(' ', $stdin));
////	$count_2nd++;
////	if($count_2nd === $n) {
////		$count_2nd = 0;
////		$count_1st++;
////	}
////}
////
////// 累積和の作成
////$dists[0][0][0] = 0;
////for($i = 0; $i < $n; $i++) {
////	$dists[$i + 1][0][0] = 0;
////	for($j = 0; $j < $n; $j++) {
////		$dists[$i + 1][$j + 1][0] = 0;
////		for($k = 0; $k < $n; $k++) {
////			$dists[$i + 1][$j + 1][$k + 1] = $dists[$i + 1][$j + 1][$k] + $as[$i][$j][$k];
////		}
////	}
////}
////
////
////[$q] = fscanf(STDIN, "%d");
////
////$qs = [];
////for($i = 0; $i < $q; $i++) {
////	$stdin = trim(fgets(STDIN));
////	$qs[] = array_map('intval', explode(' ', $stdin));
////}
////
