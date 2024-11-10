<?php

//[$n] = fscanf(STDIN, "%d");
[$n1, $n2, $m] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$maps = [];
while ($stdin = trim(fgets(STDIN))) {
	[$a, $b] = explode(' ', $stdin);
	$maps[$a - 1][] = $b - 1;
	$maps[$b - 1][] = $a - 1;
}


echo search(0, $n1, 0) + search($n1 + $n2 - 1, $n2, $n1) + 1 . PHP_EOL;

function search(int $start, int $n, int $array_start): int {
	global $maps;

	$queue = new SplQueue();
	$queue->enqueue($start);

	$dists = array_fill($array_start, $n, -1);
	$dists[$start] = 0;

	while ($queue->isEmpty() === false) {
		$node = $queue->dequeue();
		$dist = $dists[$node];

		if(isset($maps[$node]) === false) {
			continue;
		}

		foreach ($maps[$node] as $node_neighbor) {
			// 探索済み
			if($dists[$node_neighbor] !== -1) {
				continue;
			}

			$dists[$node_neighbor] = $dist + 1;
			$queue->enqueue($node_neighbor);
		}
	}

	return max($dists);
}

