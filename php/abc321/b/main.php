<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $x] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$ans = PHP_INT_MAX;
for ($i = 0; $i <= 100; $i++) {
    $as_tmps = array_merge($as, [$i]);
    sort($as_tmps);
    $ans_tmp = array_sum(array_slice($as_tmps, 1, count($as_tmps) - 2));
    if($ans_tmp >= $x) {
        $ans = min($ans, $i);
    }
}

if($ans === PHP_INT_MAX) {
    echo '-1' . PHP_EOL;
} else {
    echo $ans . PHP_EOL;
}
