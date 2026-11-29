<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
$bs = array_map('intval', explode(' ', trim(fgets(STDIN))));
$cs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$cum_diff_body_tails = array_fill(0, $n + 1, 0);
$cum_sum_bodies = array_fill(0, $n + 1, 0);
$cum_sum_tails = array_fill(0, $n + 1, 0);
for($i = $n - 1; $i >= 0 ; $i--) {
    $cum_diff_body_tails[$i] = $cum_diff_body_tails[$i + 1] + $cs[$i] - $bs[$i];
    $cum_sum_bodies[$i] = $cum_sum_bodies[$i + 1] + $bs[$i];
    $cum_sum_tails[$i] = $cum_sum_tails[$i + 1] + $cs[$i];
}
$max_pre = PHP_INT_MIN;
$max_diff_body_tails = array_fill(0, $n + 1, PHP_INT_MIN);
$max_diff_body_index_tails = array_fill(0, $n + 1, PHP_INT_MIN);
for($i = $n - 1; $i >= 0 ; $i--) {
    $value_best = $cum_diff_body_tails[$i];
    $index_best = $i;

    if ($max_diff_body_tails[$i + 1] > $value_best) {
        $value_best = $max_diff_body_tails[$i + 1];
        $index_best = $max_diff_body_index_tails[$i + 1];
    }

    $max_diff_body_tails[$i] = $value_best;
    $max_diff_body_index_tails[$i] = $index_best;
}

//print_r($cum_diff_body_tails);
//print_r($max_diff_body_tails);
//print_r($max_diff_body_index_tails);

$ans = PHP_INT_MIN;
$head_sum = $as[0];
for($head_separator = 1; $head_separator < $n - 1 ; $head_separator++) { // headの長さは最低1
    $body_separator = $head_separator + 1; // bodyの長さは最低1
    $max_diff_body_tail = $max_diff_body_tails[$body_separator];
    $max_diff_body_index_tail = $max_diff_body_index_tails[$body_separator];
    $max_sum_body = $cum_sum_bodies[$head_separator] - $cum_sum_bodies[$max_diff_body_index_tail];
    $max_sum_tail = $cum_sum_tails[$max_diff_body_index_tail];
    $ans = max($ans, $head_sum + $max_sum_body + $max_sum_tail);
    $head_sum += $as[$head_separator];
}
echo $ans . PHP_EOL;






// TODO 20251229 かなり様々な累積和が出てくるので、いい練習になる
//   - $max_diff_body_tails / $max_diff_body_index_tails の個所が、前後の比較のみにしないようにする(全体からベストの選択)
//   - tail末尾がPHP_INT_MIN とした場合、tailの長さは最低1となる
//   - 累積和の本数は、たぶんかなり減らせる(この問題の場合、diffの累積和は持たない方が賢明)
//   - 一般的に逆方向の累積和 はそこまで効率的でないあまり変わらず
//   - 動的計画法(dps[$n + 1][0, 1, 2]が最善手(4列以上にも対応)であるが、累積和の練習としてok




