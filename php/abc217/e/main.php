<?php

[$q] = fscanf(STDIN, "%d %d");

$heap = new SplPriorityQueue();
$queue = new SplQueue();

while ($stdin = trim(fgets(STDIN))) {
	$queries = explode(' ', $stdin);
	$query = $queries[0];

	if ($query === '1') {
		$q_value = (int)$queries[1];
		$queue->enqueue($q_value);
	} elseif ($query === '2') {
		// 前にヒープ・後ろにキューがある
		if ($heap->isEmpty() === false) {
			echo -$heap->extract() . PHP_EOL;
		} elseif ($queue->isEmpty() === false) {
			echo $queue->dequeue() . PHP_EOL;
		}
	} elseif ($query === '3') {
		// クエリ全体では、q(Qlog(q))
		// $queueには全体の一部が段階的に入っている
		while (!$queue->isEmpty()) {
			$h_value = $queue->dequeue();
			$heap->insert(-$h_value, -$h_value);
		}
	}
}



//$arrays = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$queries = explode(' ', $stdin);
//
//	$query = $queries[0];
//	if($query === '1') {
//		$x = $queries[1];
//		$queue->enqueue($x);
//	} else if($query === '2') {
//		if($heap->isEmpty() === true) {
//		} else {
//			echo $heap->extract() . PHP_EOL;
//		}
//	} else {
//		sort($arrays);
//	}
//}
//








//$arrays = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$queries = explode(' ', $stdin);
//	$hoge = '';
//
//	$query = $queries[0];
//	if($query === '1') {
//		$x = $queries[1];
//		array_push($arrays, $x);
//	} else if($query === '2') {
//		$value = array_shift($arrays);
//		echo $value . PHP_EOL;
//	} else {
//		sort($arrays);
//	}
//}





