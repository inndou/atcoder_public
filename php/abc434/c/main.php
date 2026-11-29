<?php

[$test_case] = fscanf(STDIN, "%d");
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

for($i = 0; $i < $test_case; $i++) {
    [$n, $h] = fscanf(STDIN, "%d %d");
    $min_pre = $h;
    $max_pre = $h;
    $is_success = true;
    $time_pre = 0;
    for($j = 0; $j < $n; $j++) {
        [$time_cur, $l, $u] = fscanf(STDIN, "%d %d %d");

        if($is_success === false) continue;

        $max_cur = min($max_pre + $time_cur - $time_pre, $u);
        $min_cur = max(max($min_pre - $time_cur - $time_pre, 1), $l);
        $time_pre = $time_cur;
        $min_pre = $min_cur;
        $max_pre = $max_cur;

        if($max_pre < $min_pre) {
            $is_success = false;
        }
    }

    if($is_success === true) {
        echo 'Yes' . PHP_EOL;
    } else {
        echo 'No' . PHP_EOL;
    }
}


// TODO 20251215 前回からの差分時間

