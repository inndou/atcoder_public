<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m, $q] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];


$grants = [];
while ($stdin = trim(fgets(STDIN))) {
	$queries = explode(' ', $stdin);

    $x = $queries[1];

    if($queries[0] === '1') {
        $y = $queries[2];
        $grants[$x][$y] = true;
    } elseif($queries[0] === '2') {
        $grants[$x]['all'] = true;
    } elseif($queries[0] === '3') {
        $y = $queries[2];
        if(isset($grants[$x]['all']) || (isset($grants[$x][$y]) && $grants[$x][$y] === true)) {
            echo 'Yes' . PHP_EOL;
        } else {
            echo 'No' . PHP_EOL;
        }
    }
}

