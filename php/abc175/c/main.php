<?php

//[$n] = fscanf(STDIN, "%d");
[$x, $k, $d] = fscanf(STDIN, "%d %d %d");

//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

if($k * $d < abs($x)) {
	echo abs($x) - $k * $d . PHP_EOL;
} else {
	if($k % 2 === 0) {
		echo min(abs($x) % ($d * 2), $d * 2 - (abs($x) % ($d * 2))) . PHP_EOL;
	} else {
		echo min(abs((abs($x) - $d)) % ($d * 2), abs(($d * 2) - (abs((abs($x) - $d)) % ($d * 2)))) . PHP_EOL;
	}
}
