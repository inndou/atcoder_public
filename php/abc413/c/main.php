<?php

[$q] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];

$queue = new SplQueue();
$pos = 0;
while ($stdin = trim(fgets(STDIN))) {
	$queries = array_map('intval', explode(' ', $stdin));

    if($queries[0] === 1) {
        $c = $queries[1];
        $x = $queries[2];
        $queue->enqueue([$x, $c]);
    } else {
        $sum = 0;
        $k = $queries[1];
        [$x, $c] = $queue->bottom();
        while ($pos + $k >= $c) { // 取り出し多い
            [$x, $c] = $queue->dequeue();
            $sum += $x * ($c - $pos);
            $k -= ($c - $pos);

            $pos = 0;
            if($queue->isEmpty() === false) {
                [$x, $c] = $queue->bottom();
            } else {
                break;
            }
        }
        if($queue->isEmpty() === false) {
            [$x, $c] = $queue->bottom();
            $pos += $k;
            $sum += $x * $k;
        }
        echo $sum . PHP_EOL;
    }
}

