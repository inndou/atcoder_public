<?php

[$n, $q] = fscanf(STDIN, "%d %s");

$queue = [];
for ($i = 1; $i <= $n; $i++) {
	$queue[] = [$i, 0];
}

while ($stdin = fscanf(STDIN, "%d %s")) {
	[$flag, $order] = $stdin;
	if($flag === 1) {
		$heads = $queue[0];
		switch ($order) {
			case 'R':
				array_unshift($queue, [$heads[0] + 1, $heads[1]]);
				break;
			case 'L':
				array_unshift($queue, [$heads[0] - 1, $heads[1]]);
				break;
			case'U':
				array_unshift($queue, [$heads[0], $heads[1] + 1]);
				break;
			case 'D':
				array_unshift($queue, [$heads[0], $heads[1] - 1]);
				break;
		}
		array_pop($queue);
		$queue = array_values($queue);
	} else {
		echo "{$queue[$order - 1][0]} {$queue[$order - 1][1]}" . PHP_EOL;
	}
}






