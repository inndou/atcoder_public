<?php

[$q] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
$stacks = [];
while ($stdin = trim(fgets(STDIN))) {
	$queries = array_map('intval', explode(' ', $stdin));

    if($queries[0] === 1) {
        $x = $queries[1];
        $stacks[] = $x;
    } else {
        $k = $queries[1];
        echo $stacks[count($stacks) - $k] . PHP_EOL;
    }
}

