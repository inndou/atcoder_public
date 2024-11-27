<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$total_count = 1;
for($i = 0; $i < $n; $i++) {
	for($j = 0; $j < intdiv($n + 1, 2); $j++) {
		$anss[$j * 2] = $total_count;
		$total_count++;
	}
	for($j = 0; $j < intdiv($n, 2); $j++) {
		$anss[$j * 2 + 1] = $total_count;
		$total_count++;
	}
	ksort($anss);
	echo implode(' ', $anss) , PHP_EOL;
}


