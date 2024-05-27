<?php


[$n, $k] = fscanf(STDIN, "%d %d");
$as = explode(' ', trim(fgets(STDIN)));

$sum = (1 / 2) * $k * ($k + 1);
$uniques = [];
$sum_tmp = 0;
foreach($as as $a) {
	if($a >= 1 && $a <= $k) {
		if (isset($uniques[$a]) === false) {
			$sum_tmp += (int)$a;
			$uniques[$a] = true;
		}
	}
}

echo number_format($sum - $sum_tmp, '0', '.', '') . PHP_EOL;
