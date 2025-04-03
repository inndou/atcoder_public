<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $k] = fscanf(STDIN, "%d %d");
$ps = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$start_ps = array_slice($ps, 0, $k);


// ヒープに入れる
$queue = new SplPriorityQueue();
foreach($start_ps as $start_p) {
	$queue->insert($start_p, -$start_p);
}


for($i = $k - 1; $i < $n; $i++) {
	if($i === $k - 1) {
		$ans_pre = $queue->extract();
		echo $ans_pre . PHP_EOL;
		continue;
	}

	if($ans_pre < $ps[$i]) {
		$queue->insert($ps[$i], -$ps[$i]);
		$ans_pre = $queue->extract();
		echo $ans_pre . PHP_EOL;
	} else {
		echo $ans_pre . PHP_EOL;
	}
}
alqfna22