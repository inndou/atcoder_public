<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$cums = array_fill(0, $n * 2, 0);
for($i = 1; $i < $n * 2; $i++) {
    $a = $as[($i - 1) % $n];
    $cums[$i] = $cums[$i - 1] + $a;
}
//var_dump($cums);

//$dists = array_fill(0, $n, array_fill(0, $m, 0));
$dists = array_fill(0, $n * 2, array_fill(0, $m, 0));
for($i = 1; $i < $n * 2; $i++) {
    $cum = $cums[$i];
    $dists[$i] = $dists[$i - 1];
    $dists[$i][$cum % $m]++;
}

//var_dump($dists);

$ans = 0;
for($i = 0; $i < $n; $i++) {
    $cum = $cums[$i];
//    echo $dists[$i + $n - 1][$cum % $m] - $dists[$i][$cum % $m] . PHP_EOL;
    $ans += $dists[$i + $n - 1][$cum % $m] - $dists[$i][$cum % $m];
}

echo $ans . PHP_EOL;



//$dists[0] = 0;
//for($i = 0; $i < $n; $i++) {
//	$dists[$i + 1] = $dists[$i] + $as[$i];
//}
//
//$remainders = [];
//for($i = 0; $i < $n; $i++) {
//	$remainders[$i] = $dists[$i + 1] % $m;
//}
//
//$remainder_counts = [];
//for($i = 0; $i < $n; $i++) {
//	$remainder_counts[$remainders[$i]] = $remainder_counts[$remainders[$i]] ?? 0;
//	$remainder_counts[$remainders[$i]]++;
//}
//
//// 算出
//$ans = 0;
//for($i = 0; $i < $n; $i++) {
//	$self_remainder = $remainders[$i];
//	$hoge = $m - $self_remainder;
//	$ans += $remainder_counts[$hoge] ?? 0;
//}
//
//echo $ans . PHP_EOL;
//
//
