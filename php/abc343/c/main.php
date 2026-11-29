<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ans = PHP_INT_MIN;
for($i = 1; $i ** 3 <= $n; $i++) {
    if(strval($i ** 3) === strrev($i ** 3)) {
        $ans = max($ans, $i ** 3);
    }
}
echo $ans . PHP_EOL;
//echo PHP_INT_MAX . PHP_EOL;
//echo strlen(PHP_INT_MAX) . PHP_EOL;

// TODO 20260103 一見計算量が多いように見えるが、通常の全探索で余裕

