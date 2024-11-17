<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$queue = new SplPriorityQueue();
$min = PHP_INT_MAX;
foreach($as as $a) {
	$queue->insert($a, $a);
	$min = min($min, $a);
}

$ans = 0;
$completed = [];
while ($queue->isEmpty() === false) {
	$a = $queue->extract();

	if($a === $min) {
		$completed[] = $a;
	} else { // 小さくしてストックに入れる
		while ($a > $min) {
			if($a % 3 === 0){
				$a = $a / 3;
			} else if($a % 2 === 0) {
				$a = $a / 2;
			} else {
				echo '-1' . PHP_EOL;
				exit;
			}
			$ans++;
		}
		if($a === $min) {
			$completed[] = $a;
		} else {
			foreach($completed as $completed_value) { // 一度吐き出す
				$queue->insert($completed_value, $completed_value);
			}
			$completed = [];
			$queue->insert($a, $a);
		}
		$min = min($min, $a);
	}
}

echo $ans . PHP_EOL;




