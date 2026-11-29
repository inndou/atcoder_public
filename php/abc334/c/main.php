<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $k] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$as = array_map('intval', explode(' ', trim(fgets(STDIN))));

function calcCums(array $as): array {
    $n = count($as);
    $cums = array_fill(0, $n, 0);
    for($i = 0; $i < $n; $i++) {
        if($i === 0) continue;
        if($i % 2 === 0) {
            $cums[$i] += $cums[$i - 1] + abs($as[$i - 1] - $as[$i - 2]);
        } else {
            $cums[$i] = $cums[$i - 1];
        }
    }
    return $cums;
}

if($k % 2 === 0) {
    $ans = 0;
    for($i = 0; $i < $k; $i++) {
        if ($i % 2 === 1) {
            $ans += $as[$i] - $as[$i - 1];
        }
    }
} else {
    $cum_forwards = calcCums($as);
    $cum_backwards = array_reverse(calcCums(array_reverse($as)));
    //print_r($cum_forwards);
    //print_r($cum_backwards);
    $ans = PHP_INT_MAX;
    for ($i = 0; $i < $k; $i += 2) {
        $ans = min($ans, $cum_forwards[$i] + $cum_backwards[$i]);
    }
}
echo $ans . PHP_EOL;





// TODO 他の解法を調べる

//if($k % 2 == 0) { // 偶数の場合、選択の余地なし(隣同士)
//    $ans = 0;
//    for($i = 0; $i < $k; $i += 2) {
//        $ans += abs($as[$i] - $as[$i+1]);
//    }
//} else { // 奇数の場合、選択の余地あり(隣同士 + どこを1つにするか)
//    // 左右からの隣通しの累積和
//    $left_cums = array_fill(0, intdiv($k, 2) + 1 , 0);
//    for($i = 2; $i < $k; $i += 2) {
//        $left_cums[intdiv($i, 2)] += $left_cums[intdiv($i, 2) - 1] + abs($as[$i - 2] - $as[$i - 1]);
//    }
//    var_dump($left_cums);
//
//    $right_cums = array_fill(0, intdiv($k, 2) + 1 , 0);
//    for($i = $k - 2; $i > 0; $i -= 2) {
//        $right_cums[intdiv($i, 2)] += $right_cums[intdiv($i, 2) + 1] + abs($as[$i] - $as[$i + 1]);
//    }
//    var_dump($right_cums);
//
//    $ans = PHP_INT_MAX;
//    for($i = 0; $i < intdiv($k, 2) + 1; $i++ ) {
//        $ans = min($ans, $left_cums[$i] + $right_cums[$i]);
//    }
//
////    $ans = PHP_INT_MAX;
////    for($i = 0; $i < $k; $i += 2) {
////        $ans_tmp = 0;
////        for($j = 0; $j < $k - 1; $j += 2) { // TODO あっているが、LTEの可能性あり
////            if($i === $j) {
////                $j--;
////                continue;
////            }
////            $ans_tmp += abs($as[$j] - $as[$j+1]);
////        }
////        $ans = min($ans, $ans_tmp);
////    }
//}
//
//echo $ans . PHP_EOL;



// TODO 20250907 比較的得意なセット。多少時間が掛かっている。隣の奇妙同士・偶数・奇数の場合でどこを残すか
//   TODO 20250907 1 2 4 7 8 の場合 2 - 1, 7 - 4 を累積する
//     4 3
//     1 3 4
//     のサンプルなどかなり手こずった印象
//   TODO 現在の解法以外の左右からの累積和は、いずれもかなり長時間苦戦して実装自体に頓挫している(継ぎ目をどうするか)