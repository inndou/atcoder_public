<?php

[$n] = fscanf(STDIN, "%d");
$abs = [];
$queue = new SplPriorityQueue();
while ([$a, $b] = fscanf(STDIN, "%d %d")) {
	$abs[] = [$a, $b];
	$queue->insert([$a, $b], -$b);
}

$ans = 0;
$complete_prev = 1;
while ($queue->isEmpty() === false) {
	[$start, $complete] = $queue->extract();
	if($start < $complete_prev) {
		continue;
	}

	$ans++;
	$complete_prev = $complete;
}

echo $ans . PHP_EOL;


