<?php

[$n, $m] = fscanf(STDIN, "%d %d");

$mod = 998244353;

$bin = '';
while ($m > 0) {
    $bin = ($m % 2) . $bin;
    $m = intdiv($m, 2);
}

//echo $bin . PHP_EOL;

$ans = 0;
for($i = 0; $i < strlen($bin); $i++) {
    if($bin[strlen($bin) - $i - 1] == '0') continue;

    $base = 2 ** $i;
    $ans += intdiv($n, $base * 2) * $base % $mod; // ブロックの半分
//    echo $ans . PHP_EOL;
    $ans += max(
        ($n %  ($base * 2) + 1) - $base,
        0
    ) % $mod;
//    echo $ans . PHP_EOL;
}
echo $ans % $mod . PHP_EOL;







// TODO 20251011 発想はokなので高速に求められるようにする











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
