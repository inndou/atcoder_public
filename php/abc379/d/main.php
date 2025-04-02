<?php

[$q] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];

$queue = new SplQueue();
$timer_total = 0;
while ($stdin = trim(fgets(STDIN))) {
	$queries = explode(' ', $stdin);

	if($queries[0] === '1') {
        $queue->enqueue($timer_total);
	} elseif ($queries[0] === '2') {
		$t = intval($queries[1]);
        $timer_total += $t;
	} else {
        $h = intval($queries[1]);
        $ans = 0;
        while ($queue->isEmpty() === false) {
            $timer = $queue->bottom();
            if($timer_total - $timer >= $h) {
                $queue->dequeue();
                $ans++;
            } else {
                break;
            }
        }
        echo $ans . PHP_EOL;
	}
}

