<?php

[$n, $k] = fscanf(STDIN, "%d %d");
$as = explode(' ', trim(fgets(STDIN)));

$sum = $k * ($k + 1) / 2;
$uniques = [];
foreach($as as $a) {
	if($a >= 1 && $a <= $k) {
		if (isset($uniques[$a]) === false) {
			$sum -= (int)$a;
			$uniques[$a] = true;
		}
	}
}

echo number_format($sum, '0', '.', '') . PHP_EOL;
