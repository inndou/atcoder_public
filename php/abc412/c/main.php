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
    $ss = array_map('intval', explode(' ', trim(fgets(STDIN))));

    $s_start = $ss[0];
    $s_end = $ss[$n - 1];
    $ss_tmp = array_slice($ss, 1, $n - 2);
    sort($ss_tmp);
    $ss = array_merge([$s_start], $ss_tmp, [$s_end]);


    $cnt = 0;
    $s_pre = $ss[0];
    $minus = 0;
    for($j = 0; $j < $n;) {
        $k = $j + 1;
        $has_answer = false;
        while($k < $n && $ss[$j] * 2 >= $ss[$k]) {
            $k++;
            $has_answer = true;
        }
        if($k === $n) {
            if($ss[$j] * 2 >= $ss[$k - 1]) { // 条件を満たしている
                $cnt++;
                break;
            } else { // 条件を満たしていない
                // そのまま
            }
        }
        if($has_answer === false) {
            echo '-1' . PHP_EOL;
            continue 2;
        }

        $k--;
        $j = $k;
        $cnt++;
    }
    echo $cnt + 1 . PHP_EOL;
}

