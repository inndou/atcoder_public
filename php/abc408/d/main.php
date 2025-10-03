<?php

[$t] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

for($i = 0; $i < $t; $i++) {
    [$n] = fscanf(STDIN, "%d");
    [$s] = fscanf(STDIN, "%s");

    $one_sum_max = PHP_INT_MIN;
    $one_sum_tmp = 0;
    $one_sum = 0;
    $zero_sum = 0;
    $zero_sum_tmp = 0;

    $first_one_started = false;
    for($j = 0; $j < $n; $j++) {
        if($s[$j] === '1') {
            $first_one_started = true;
        }

        if($first_one_started === true) {
            if($s[$j] === '0') { // 0について
                $zero_sum_tmp++;
            } else {
                $zero_sum += $zero_sum_tmp;
                $zero_sum_tmp = 0;
            }

            if($s[$j] === '1') { // 1について
                $one_sum++;
                $one_sum_tmp++;
            } else {
                $one_sum_max = max($one_sum_max, $one_sum_tmp);
                $one_sum_tmp = 0; // 1の連続が終わったのでリセット
            }
        }
    }

    // 1が末尾まで連続の場合
    if($one_sum_tmp !== 0) {
        $one_sum_max = max($one_sum_max, $one_sum_tmp);
    }

    echo min($one_sum - $one_sum_max, $zero_sum) . PHP_EOL;
}
