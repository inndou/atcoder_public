<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $k] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$as = array_map('intval', explode(' ', trim(fgets(STDIN))));

if($k % 2 == 0) { // 偶数の場合、選択の余地なし(隣同士)
    $ans = 0;
    for($i = 0; $i < $k; $i += 2) {
        $ans += abs($as[$i] - $as[$i+1]);
    }
} else { // 奇数の場合、選択の余地あり(隣同士 + どこを1つにするか)
    // 左右からの隣通しの累積和
    $left_cums = array_fill(0, intdiv($k, 2) + 1 , 0);
    for($i = 2; $i < $k; $i += 2) {
        $left_cums[intdiv($i, 2)] += $left_cums[intdiv($i, 2) - 1] + abs($as[$i - 2] - $as[$i - 1]);
    }
    var_dump($left_cums);

    $right_cums = array_fill(0, intdiv($k, 2) + 1 , 0);
    for($i = $k - 2; $i > 0; $i -= 2) {
        $right_cums[intdiv($i, 2)] += $right_cums[intdiv($i, 2) + 1] + abs($as[$i] - $as[$i + 1]);
    }
    var_dump($right_cums);

    $ans = PHP_INT_MAX;
    for($i = 0; $i < intdiv($k, 2) + 1; $i++ ) {
        $ans = min($ans, $left_cums[$i] + $right_cums[$i]);
    }

//    $ans = PHP_INT_MAX;
//    for($i = 0; $i < $k; $i += 2) {
//        $ans_tmp = 0;
//        for($j = 0; $j < $k - 1; $j += 2) { // TODO あっているが、LTEの可能性あり
//            if($i === $j) {
//                $j--;
//                continue;
//            }
//            $ans_tmp += abs($as[$j] - $as[$j+1]);
//        }
//        $ans = min($ans, $ans_tmp);
//    }
}

echo $ans . PHP_EOL;



// TODO 20250907 比較的得意なセット。多少時間が掛かっている。隣の奇妙同士・偶数・奇数の場合でどこを残すか
//   TODO 20250907 1 2 4 7 8 の場合 2 - 1, 7 - 4 を累積する
//     4 3
//     1 3 4
//     のサンプルなどかなり手こずった印象