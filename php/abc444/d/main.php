<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$max = 10 ** 5 * 2 + 10;
$imos = array_fill(0, $max + 1, 0);
for($i = 0; $i < $n; $i++) {
    $imos[0]++;
    $imos[$as[$i]]--;
}
//print_r($imos);

$cums = array_fill(0, $max + 1, 0);
$digit = 0;
$rest = 0;
$sum = 0;
for($i = 0; $i < $max + 1; $i++) {
    $sum = $sum + $imos[$i];
    $digit = $sum + $rest;
    $rest = intdiv($digit, 10) ;
    $digit %= 10;
    $cums[$i] = $digit;
}

echo ltrim(implode('', array_reverse($cums)), '0') . PHP_EOL;




