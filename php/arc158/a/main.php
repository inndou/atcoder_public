<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

for($i = 0; $i < $n; $i++) {
    $xs = array_map('intval', explode(' ', trim(fgets(STDIN))));

    $min = min($xs);
    $max = max($xs);
    $mid = 0;
    $has_min = false;
    $has_max = false;
    for($j = 0; $j < 3; $j++) {
        if($xs[$j] === $min && $has_min === false) {
            $has_min = true;
            continue;
        }
        if($xs[$j] === $max && $has_max === false) {
            $has_max = true;
            continue;
        }
        $mid = $xs[$j];
        break;
    }

    // midとの差分
    $min -= $mid;
    $max -= $mid;
    $mid -= $mid;

    // 全部が偶数
    if($min % 2 === 0 && $max % 2 === 0) {
        $min /= 2;
        $max /= 2;
    } else {
        echo '-1' . PHP_EOL;
        continue;
    }

    // 余りが０
    if(($min + $max) % 3 === 0) {
        // 最小回数
        $ans = 0;
        $ans += abs(intdiv($min, 3)) * 2;
        $ans += abs(intdiv($max, 3)) * 2;
        if($min % 3 === 0 && $max % 3 === 0) {

        } else {
            $ans++;
        }
        echo $ans . PHP_EOL;
    } else {
        echo '-1' . PHP_EOL;
    }
}























