<?php

[$n, $m] = fscanf(STDIN, "%d %d");

$uvc = [];
while ($stdin = trim(fgets(STDIN))) {
	$uvc[] = explode(' ', $stdin);
}

$maps = [];
foreach ($uvc as $key => $uvc_values) {
	$maps[$uvc_values[0]][$uvc_values[1]] = $uvc_values[2];
}



$dists = [];
$queue = new SplPriorityQueue();

$queue->insert(0, 0);
$dists[0] = 0;

$done = [];
while ($queue->isEmpty() === false) {
	$node = $queue->extract();
	if(isset($done[$node])) {
		continue;
	}

	foreach($maps[$node] as $to => $cost) {
		if(isset($dists[$to]) === true && $dists[$to] < $dists[$node] + $cost) {
			continue;
		}

		$dists[$to] = $dists[$node] + $cost;
		$queue->insert($to, -$dists[$to]);
	}

	$done[$node] = true;
}

echo $dists[$n - 1] . PHP_EOL;


