<?php

[$n] = fscanf(STDIN, "%d");

$abs = [];
for($i = 0; $i < $n; $i++) {
    [$a, $b] = fscanf(STDIN, "%d %d");
    if($a > $b) [$a, $b] = [$b, $a];
    $abs[] = [$a, -1];
    $abs[] = [$b, $a];
}

usort($abs, function($xs, $ys) {
    return $xs[0] - $ys[0];
});

$stacks = [];
for($i = 0; $i < $n * 2; $i++) {
    [$pos_cur, $pair_cur] = $abs[$i];
    if(count($stacks) > 0) {
        [$pos_pre, $pair_pre] = $stacks[count($stacks) - 1];
        if($pair_pre === -1) {
            if ($pair_cur === $pos_pre) { // match
                array_pop($stacks);
            } else {
                $stacks[] = [$pos_cur, $pair_cur];
            }
        } else {
            $stacks[] = [$pos_cur, $pair_cur];
        }
    } else {
        $stacks[] = [$pos_cur, $pair_cur];
    }
}

if(count($stacks) > 0) {
    echo 'Yes' . PHP_EOL;
} else {
    echo 'No' . PHP_EOL;
}




//$abs = [];
//$i = 0;
//$abs = [];
//while ($stdin = trim(fgets(STDIN))) {
//	[$a, $b] = array_map('intval', explode(' ', $stdin));
//    $a--; $b--;
//    if($a > $b) { // 方向の統一 $a が小さい
//        [$a, $b] = [$b, $a];
//    }
//    $abs[$a] = $i;
//    $abs[$b] = $i;
//    $i++;
//}
//
//ksort($abs);
//
//$stacks = [];
//foreach($abs as $pos_cur => $i_cur) {
//    [$pos_pre, $i_pre] = end($stacks);
//    if($i_pre === $i_cur) {
//        array_pop($stacks);
//    } else {
//        array_push($stacks, [$pos_cur, $i_cur]);
//    }
//}
//
//if(count($stacks) > 1) {
//    echo 'Yes' . PHP_EOL;
//} else {
//    echo 'No' . PHP_EOL;
//}










//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//$starts = [];
//$abs = [];
//while ($stdin = trim(fgets(STDIN))) {
//	[$a, $b] = array_map('intval', explode(' ', $stdin));
//    $a--; $b--;
//    if($a > $b) { // 方向の統一 $a が小さい
//        [$a, $b] = [$b, $a];
//    }
//    $abs[$a] = $b;
//
//    if($b - $a === 1 || ($b === $n * 2 - 1 && $a === 0)) {
//        $starts[] = [$a, $b];
//    }
//}
//
//if(count($starts) !== 2) {
//    echo 'Yes' . PHP_EOL;
//    exit;
//}
//
//// スタートをわかりやすい方にする
//$start_values = $starts[0];
//if($starts[0][0] === 0 || $starts[0][1] === 0) {
//    $start_values = $starts[1];
//}
//
//[$a_prev, $b_prev] = $start_values;
//$a_cur = $a_prev - 1;
////$is_a_zero_over = false;
////$is_b_zero_over = false;
//$b_dir = 'plus';
//
//$cnt = 0;
//while(true) {
//    // $aが増えて$bが減る
//    if(isset($abs[$a_cur]) === false) {
//        echo 'Yes' . PHP_EOL;
//        exit;
//    }
//    $b_cur = $abs[$a_cur];
//    // a(issetで評価)
//    // b
//    if($b_cur !== $b_prev + 1) {
//        echo 'Yes' . PHP_EOL;
//        exit;
//    }
//
//    if($cnt >= $n - 2) break;
//    $cnt++;
//
//    // prev の入れ替え
//    $a_prev = $a_cur;
//    $b_prev = $b_cur;
//
//    if($a_prev === 0) $a_prev += $n;
//    if($b_prev === 0) $b_prev -= $n;
//
//    // a_cur
//    $a_cur = $a_prev - 1;
//}
//
//echo 'No' . PHP_EOL;


// TODO 20250913 (1,2), (3,4), (5,6) の場合、非交差 このパターンと平行ないくつかの線の組合せもありうる
// TODO 円を切り開いて、交点があるか考える(円の弦のよくあるパターン)。その後スタックによって判断
// TODO @see https://atcoder.jp/contests/abc338/editorial/9172
//   - pairs と is_openersでアルゴリズム を記述した方が高速 anki


