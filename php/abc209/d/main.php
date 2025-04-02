<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $q] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$graphs = [];
for($i = 0; $i < $n - 1; $i++) {
	$stdin = trim(fgets(STDIN));
	[$a, $b] = array_map('intval', explode(' ', $stdin));
	$graphs[$a - 1][] = $b - 1;
	$graphs[$b - 1][] = $a - 1;
}

// bfs
$queue = new SplQueue();
$queue->enqueue(0);

$dists = array_fill(0, $n, -1);
$dists[0] = 0;

while ($queue->isEmpty() === false) {
	$node = $queue->dequeue();
	$dist = $dists[$node];

	foreach ($graphs[$node] as $neighbor_node) {
		// 探索済み
		if($dists[$neighbor_node] >= 0) {
			continue;
		}

		$dists[$neighbor_node] = $dist + 1;
		$queue->enqueue($neighbor_node);
	}
}

for($i = 0; $i < $q; $i++) {
	$stdin = trim(fgets(STDIN));
	[$c, $d] = array_map('intval', explode(' ', $stdin));
	if(abs($dists[$c - 1] - $dists[$d - 1]) % 2 === 1) {
		echo 'Road' . PHP_EOL;
	} else {
		echo 'Town' . PHP_EOL;
	}
}
