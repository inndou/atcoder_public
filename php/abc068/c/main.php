<?php


[$n, $m] = fscanf(STDIN, "%d %d");
$graphs = [];
while ([$a ,$b] = fscanf(STDIN, "%d %d")) {
	$graphs[$a][] = $b;
	$graphs[$b][] = $a;
}



$queue = new SplQueue();
$distances = array_fill(1, $n, -1);

$queue->enqueue(1);
$distances[1] = 0;

while($queue->isEmpty() === false) {
	$node = $queue->dequeue();

	if(isset($graphs[$node]) === false) {
		continue;
	}

	foreach ($graphs[$node] as $next_node) {
		if($distances[$next_node] !== -1) {
			continue;
		}

		// 3回目の場合、スキップ
		// 到達可能
		if($distances[$node] < 2 && $next_node === $n) {
			echo "POSSIBLE" . PHP_EOL;
			exit;
		}

		$distances[$next_node] = $distances[$node] + 1;
		$queue->enqueue($next_node);
	}
}

echo "IMPOSSIBLE" . PHP_EOL;
