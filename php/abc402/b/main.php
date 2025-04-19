<?php

[$q] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
$queue = new SplQueue();
while ($stdin = trim(fgets(STDIN))) {
	$queries = explode(' ', $stdin);

    if($queries[0] === '1') {
        $queue->enqueue($queries[1]);
    } else {
        if($queue->isEmpty() === false) {
            echo $queue->dequeue() . PHP_EOL;
        } else {
            echo -1 . PHP_EOL;
        }
    }
}

