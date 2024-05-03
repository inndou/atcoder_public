<?php

fscanf(STDIN, "%d %d", $n, $k);
$a = fgets(STDIN);
$as = explode(" ", trim($a));


$as_unique = array_unique($as);
$result = (int)($k * ($k + 1) / 2); // 1からkまでの和

foreach($as_unique as $a_value) {
	if($k < 1 || $a_value > $k) {
		continue;
	}

	$result -= $a_value;
}

echo number_format($result, 0, ',', '') . PHP_EOL;




