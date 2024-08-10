<?php

[$q] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$bags = [];
while ($stdin = trim(fgets(STDIN))) {
	$queries = explode(' ', $stdin);

	if($queries[0] === '1') {
		$x = $queries[1];
		$bags[$x] ??= 0;
		$bags[$x]++;
	} else if($queries[0] === '2') {
		$x = $queries[1];
		$bags[$x]--;
		if($bags[$x] === 0) {
			unset($bags[$x]);
		}
	} else {
		echo count($bags) . PHP_EOL;
	}
}
