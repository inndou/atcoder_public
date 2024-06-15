<?php

//[$n] = fscanf(STDIN, "%d %d");
[$n, $y] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}



for($i = 0; $i <= $n; $i++) {
	for($j = 0; $j <= $n - $i ; $j++) {
		$k = $n - $i - $j;
		if($k < 0) continue;

		if($i * 10000 + $j * 5000 + $k * 1000 === $y) {
			echo "$i $j $k" . PHP_EOL;
			exit;
		}
	}
}

echo '-1 -1 -1' . PHP_EOL;


