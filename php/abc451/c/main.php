<?php

[$q] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$queue = new SplPriorityQueue();
for($i = 0; $i < $q; $i++) {
    [$query, $h] = fscanf(STDIN, "%d %d");
    if($query === 1 ){
        $queue->insert($h, -$h);
    } else {
        while($queue->isEmpty() === false && $queue->top()<= $h) {
            $queue->extract();
        }
    }
    echo $queue->count() . PHP_EOL;
}
