<?php

[$n, $k] = fscanf(STDIN, "%d %d");
$as = explode(' ', trim(fgets(STDIN)));

$a_set = [];
foreach ($as as $a) {
    $a_set[$a] = true;
}

$a_sum = 0;
foreach ($a_set as $a => $bool) {
    if($a > $k) continue;
    $a_sum += $a;
}

echo gmp_strval(gmp_sub(gmp_div(gmp_mul($k, ($k + 1)), 2), $a_sum)) . PHP_EOL;

//$sum = $k * ($k + 1) / 2;
//$uniques = [];
//foreach($as as $a) {
//	if($a >= 1 && $a <= $k) {
//		if (isset($uniques[$a]) === false) {
//			$sum -= (int)$a;
//			$uniques[$a] = true;
//		}
//	}
//}
//
//echo number_format($sum, '0', '.', '') . PHP_EOL;
