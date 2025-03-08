<?php

[$q] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
$stacks = array_fill(0, 100, 0);
while ($stdin = trim(fgets(STDIN))) {
	$queries =  explode(' ', $stdin);
    if($queries[0] === '1') {
        $x = $queries[1];
        $stacks[] = $x;
    } else {
        echo array_pop($stacks) . PHP_EOL;
    }
}

