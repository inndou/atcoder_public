<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

//$started = array_fill(0, $n, false);
$visited = [];
for($i = 0; $i < $n; $i++) {
	$start = $i;
	$pos_cur= $i;
	do {
		if(isset($visited[$pos_cur + 1])) {
			break;
		}
		$visited[$pos_cur + 1] = true;
		$pos_cur = $as[$pos_cur] - 1;
	} while ($pos_cur !== $start);

	if($pos_cur === $start) {
		echo count($visited) . PHP_EOL;
		echo implode(' ', array_keys($visited)) . PHP_EOL;
		exit();
	}
}


