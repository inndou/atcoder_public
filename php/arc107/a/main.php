<?php

// [$n] = fscanf(STDIN, "%d %d");
// [$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

[$a, $b, $c] = fscanf(STDIN, "%d %d %d");

$ans = 0;
for($i = 1; $i <= $a; $i++) {
	for($j = 1; $j <= $b; $j++) {
		for($k = 1; $k <= $c; $k++) {
			$ans += $i * $j * $k;
		}
	}
}

echo $ans . PHP_EOL;