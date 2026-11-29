<?php

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$mod = 998244353;

$len_max = strlen($s);
$len = 0;
$sum = 0;
$ans = 0;
$char_pre = '';
for($i = 0; $i < $len_max; $i++) {
    $char_cur = $s[$i];

    if($char_cur === $char_pre) {
        $ans = ($ans + $sum) % $mod;
        $len = 1;
        $sum = 1;
    } else {
        // 集計 or ジワ集計
        $len += 1;
        $sum = ($sum + $len) % $mod;
    }

    $char_pre = $char_cur;
}

$ans = ($ans + $sum) % $mod;


echo $ans . PHP_EOL;

