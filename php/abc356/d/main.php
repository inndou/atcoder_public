<?php

[$n, $m] = fscanf(STDIN, "%d %d");



$bin = '';
while ($m > 0) {
    $bin = ($m % 2) . $bin;
    $m = intdiv($m, 2);
}

//echo $bin . PHP_EOL;

$ans = 0;
for($i = 0; $i < strlen($bin); $i++) {
    if($bin[$i] == '0') continue;

    $base = 2 ** $i;
    $ans += intdiv($n, $base * 2) * $base;
    $ans += max($n - intdiv($n, $base * 2) * $base * 2 - intdiv($n, $base * 2) * $base, 0); // TODOこの部分の練り直し
}
echo $ans . PHP_EOL;


















//$ans = 0;
//for($i = 0; $i < $n; $i++) {
//	$tmp = $i & $m;
//	$tmp2 = decbin($tmp);
//	$count = substr_count($tmp2, '1');
//	$ans += $count;
//}
//
//echo $ans % 998244353 . PHP_EOL;
//
