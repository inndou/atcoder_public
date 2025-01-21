<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$maps = [];
while ($stdin = trim(fgets(STDIN))) {
	[$a, $b] = explode(' ', $stdin);
    $maps[$a - 1][] = $b - 1;
    $maps[$b - 1][] = $a - 1;
}

$routes = array_fill(0, $n, 0);
$queue = new SplQueue();

$routes[0] = 1;
$queue->enqueue(0);

while ($queue->isEmpty() === false) {
    $node = $queue->dequeue();
    $route = $routes[$node];

    foreach ($maps[$node] as $neighbor_nodes)
}