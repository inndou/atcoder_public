<?php


[$n, $k] = fscanf(STDIN, "%d %d");
$p = trim(fgets(STDIN));
$ps = explode(' ', $p);

$value_indexes = [];
foreach ($ps as $value => $p) {
	$value_indexes[$p] = $value + 1;
}

ksort($value_indexes);

$ans = PHP_INT_MAX;
$queue_for_max = new SplPriorityQueue();
$queue_for_min = new SplPriorityQueue();

foreach ($value_indexes as $value => $index) {
	$queue_for_max->insert([$value, $index], $index);
	$queue_for_min->insert([$value, $index], -$index);

	if($value < $k) { // 連続したk個の値を取得するまで待機
		continue;
	}

	while (true) {
		$value_indexes_maxes = $queue_for_max->top();
		$value_max = $value_indexes_maxes[0];
		$index_max = $value_indexes_maxes[1];
		if ($value_max <= $value - $k) {
			$queue_for_max->next();
		} else {
			$max = $index_max;
			break;
		}
	}

	while (true) {
		$value_indexes_mines = $queue_for_min->top();
		$value_min = $value_indexes_mines[0];
		$index_min = $value_indexes_mines[1];
		if ($value_min <= $value - $k) {
			$queue_for_min->next();
		} else {
			$min = $index_min;
			break;
		}
	}

	$ans = min($max - $min, $ans);
}

echo $ans . PHP_EOL;






































