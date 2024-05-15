<?php


[$n] = fscanf(STDIN, "%d");
$as = explode(' ', trim(fgets(STDIN)));

$dists = [];
foreach ($as as $a) {
	$dists[$a] = true;
}

$queue = new SplPriorityQueue();
foreach ($dists as $dist => $value) {
	$queue->insert($dist, $dist);
}

$queue->extract();
echo $queue->top() . PHP_EOL;


