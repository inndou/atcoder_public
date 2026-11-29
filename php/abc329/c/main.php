<?php

[$n] = fscanf(STDIN, "%d");
[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$dists = [];
for($i = 0; $i < $n;) {
    $j = $i;
    while($j < $n && $s[$i] === $s[$j]) {
        $dists[$s[$i]] ??= 0;
        $dists[$s[$i]]  = max($dists[$s[$i]], $j - $i + 1);
        $j++;
    }

    $i = $j;
}

$ans = 0;
foreach ($dists as $char => $value) {
    $ans += $value;
}
echo $ans . PHP_EOL;





//$anss = [];
//for($i = 0; $i < $n;) {
//    $j = $i;
//    $ans = '';
//    while($j < $n && $s[$i] === $s[$j]) {
//        $ans .= $s[$i];
////       $ans = str_repeat($s[$i], $j - $i + 1);
//        $cnt = $j - $i + 1;
//       $anss[$s[$i] . ':' . $cnt] = true;
//       $j++;
//    }
//
//    $i = $j;
//}
//
//
//echo count($anss) . PHP_EOL;

// TODO 20251128 python 度数分布でokである