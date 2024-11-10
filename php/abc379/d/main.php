<?php

[$q] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];

while ($stdin = trim(fgets(STDIN))) {
	$queries[] = explode(' ', $stdin);

	if($queries[0] === '1') {
		$queries[1] = str_split($queries[1]);
	} elseif ($queries[0] === '2') {
		$queries[1] = str_split($queries[1]);
		$queries[2] = str_split($queries[2]);
	} else {
		$queries[1] = str_split($queries[1]);
	}
}

