<?php

[$n, $m] = fscanf(STDIN, "%d %d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$graph = [];
while ($stdin = trim(fgets(STDIN))) {
	[$a, $b] = array_map('intval', explode(' ', $stdin));
	$graph[$a][] = $b;
}

for($i = 1; $i <= $n; $i++) {
	if(isset($graph[$i]) === false) {
		$graph[$i] = [];
	}
}



// 初期値
$queue = new SplQueue();
$distances= array_fill(1, $n + 1, -1);

$queue->enqueue(1);
$distances[1] = 0;

// 探索
while ($queue->isEmpty() === false) {
	$node = $queue->dequeue();

	// 隣接する頂点の探索
	foreach ($graph[$node] as $neighbor_node) {
		// 1に戻った
		if ($neighbor_node === 1) {
			echo $distances[$node] + 1 . PHP_EOL;
			exit;
		}

		// 探索済み
		if ($distances[$neighbor_node] !== -1) {
			continue;
		}

		// 未探索
		$queue->enqueue($neighbor_node);
		$distances[$neighbor_node] = $distances[$node] + 1;
		// cf. 1だけ深くする
    }
}

echo -1 . PHP_EOL;


