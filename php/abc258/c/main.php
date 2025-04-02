<?php

[$n, $q] = array_map('intval', fscanf(STDIN, "%d %d"));
[$s] = fscanf(STDIN, "%s");
//$as = explode(' ', trim(fgets(STDIN)));


$count = 0;
while ($stdin = trim(fgets(STDIN))) {
	$queries = explode(' ', $stdin);

	if($queries[0] === '1') {
		$count -= $queries[1];
		if($count < 0) {
			$count = $n + $count;
		}
	} else {
		$tmp = $count + $queries[1] - 1;
		if($tmp >= $n) {
			$tmp = $tmp % $n;
		} else if($tmp < 0) {
			$tmp = $n + $tmp;
		}

		echo $s[$tmp] . PHP_EOL;
	}
}

