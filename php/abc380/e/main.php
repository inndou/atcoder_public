<?php

[$n, $q] = fscanf(STDIN, "%d %d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];


while ($stdin = trim(fgets(STDIN))) {
	$queries[] = explode(' ', $stdin);

	if($queries[0] === '1') {
		$x = $queries[1];
		$c = $queries[2];
	} else {
		$c = $queries[1];
	}
}

