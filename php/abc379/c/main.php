<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
$xs = array_map('intval', explode(' ', trim(fgets(STDIN))));
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$as = array_reverse($as);
$xs = array_reverse($xs);



$queue = new SplQueue();
for($i = 0; $i < $n; $i++) {
	$queue->enqueue($i);
}

$ans = 0;
foreach ($xs as $key => $x) {
	$a = $as[$key];
	$space_prev = -1;
	for($i = 0; $i < $a; $i++) {
			$space = $queue->dequeue();

		$value = ($n - $x) - $space;
		if($value <= 0) { // 移動できる分だけ移動
			break;
		}
		$ans += $value;

		if($queue->isEmpty()) {
			echo $ans . PHP_EOL;
			exit();
		}
	}
}

if($queue->isEmpty()) {
	echo $ans . PHP_EOL;
	exit();
}

echo '-1' . PHP_EOL;
