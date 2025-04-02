<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

rsort($as);
$j = 0; // 上
$ans = 0;
for($i = 0; $i < $n; $i++) { // 下
    while ($j < $n && $as[$i] < $as[$j] * 2) {
        $j++;
    }

    if($j > $j) {
        $j++;
    } else {
        $ans += $n - $j;
    }
}

echo $ans . PHP_EOL;


