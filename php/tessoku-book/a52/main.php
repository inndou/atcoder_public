<?php

[$q] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$queue = new SplQueue();
for($i = 0; $i < $q; $i++) {
    $queries = explode(' ', trim(fgets(STDIN)));
    if($queries[0] === '1') {
        $x = $queries[1];
        $queue->enqueue($x);
    } else if($queries[0] === '2') {
        echo $queue->bottom() . PHP_EOL;
    } else {
        $queue->dequeue();
    }
}


