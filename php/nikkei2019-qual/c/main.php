<?php

[$n] = fscanf(STDIN, "%d");
$abs = [];
$a_lists = new SplPriorityQueue();
$b_lists = new SplPriorityQueue();
$count = 0;
while ([$a, $b] = fscanf(STDIN, "%d %d")) {
	$abs[$count] = [$a, $b];
	$a_lists->insert([$count, $a, $b], $a - $b);
	$b_lists->insert([$count, $a, $b], $b - $a);
}


$done = [];
$ans = 0;
for($i = 0; $i < $n; $i++) {
	if($i % 2 === 0) {
		while ($a_lists->isEmpty() === false) {
			[$count, $a, $b] = $a_lists->extract();
			if(isset($done[$count]) === false) {
				$done[$count] = true;
				$ans += $a;
				break;
			}
		}
	} else {
		while ($b_lists->isEmpty() === false) {
			[$count, $a, $b] = $b_lists->extract();
			if(isset($done[$count]) === false) {
				$done[$count] = true;
				$ans -= $b;
				break;
			}
		}
	}
}

echo $ans . PHP_EOL;


