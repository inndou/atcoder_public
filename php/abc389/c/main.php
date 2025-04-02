<?php

[$q] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];



$start_count = 0;
$end_count = 0;
$dists[0] = 0;
while ($stdin = trim(fgets(STDIN))) {
    $queries = explode(' ', $stdin);

    if($queries[0] == 1){
        $l = $queries[1];
        $dists[$end_count + 1] = $dists[$end_count] + $l;
        $end_count++;
    } else if($queries[0] == 2){
        $start_count++;
    } else if($queries[0] == 3){
        $k = $queries[1];
//        $ans = $dists[$k - 1 - $start_count] - $dists[$start_count];
        $ans = $dists[$start_count + $k - 1] - $dists[$start_count];
        echo $ans . PHP_EOL;
    }
}

