<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$dps = array_fill(0, $n + 1, array_fill(0, 10, 0));
$dps[0][0] = 1;
$mod = 998244353;
$queue = new SplQueue();
foreach ($as as $a) {
	$queue->enqueue($a);
}

$dps = array_fill(0, $n + 1, []);
$start_queue = new SplQueue();
foreach ($as as $a) {
	$start_queue->enqueue($a);
}
$queue_packs[] = $start_queue;
$dps[0][0] = 1;


// TODO queue
// TODO queueは別に保存
for($i = 1; $i < $n + 1; $i++) {
	$array_tmp = [];
	foreach ($dps[$i] as $j => $count_pre) {
		$queue_pre = $queue_packs[0];
		$x = $queue_pre->dequeue();
		$y = $queue_pre->dequeue();

		// F
		$dps[$]


		// G
	}
}

// TODO anki modのこうk式

for($i = 1; $i < $n + 1; $i++) {
	$x = $queue->dequeue();
	// TODO 1の場合
	$y = $queue->dequeue();
	for($j = 1; $j < 10; $j++) {
		// F
		$dps[$i][($x + $y) % 10] = $dps[$i - 1][$j] % $mod;

		// G
		$dps[$i][($x * $y) % 10] = $dps[$i - 1][$j] % $mod;
	}
}

var_dump($dps);


