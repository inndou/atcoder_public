<?php

[$y] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ans = 0;
if($y % 4 != 0) {
	$ans = 365;
} else {
	if($y % 100 != 0) {
		$ans = 366;
	} else {
		if($y % 400 != 0) {
			$ans = 365;
		} else {
			$ans = 366;
		}
	}
}

echo $ans . PHP_EOL;
