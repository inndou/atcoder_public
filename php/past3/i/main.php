<?php

[$n] = fscanf(STDIN, "%d");
[$q] = fscanf(STDIN, "%d");

$xs = range(0, $n);
$ys = range(0, $n);
$is_translate = false;
while ($query = trim(fgets(STDIN))) {
	$queries = array_map('intval', explode(' ', $query));

	if($queries[0] === 1) {
		$a = $queries[1];
		$b = $queries[2];
		[$xs[$a - 1], $xs[$b - 1]] = [$xs[$b - 1], $xs[$a - 1]];
	} else if($queries[0] === 2) {
		$a = $queries[1];
		$b = $queries[2];
		[$ys[$a - 1], $ys[$b - 1]] = [$ys[$b - 1], $ys[$a - 1]];
	} else if($queries[0] === 3) {
		[$xs, $ys] = [$ys, $xs];
		$is_translate = !$is_translate;
	} else if($queries[0] === 4) {
		$a = $queries[1];
		$b = $queries[2];
		if($is_translate === true) {
			$i = $ys[$b - 1] + 1;
			$j = $xs[$a - 1] + 1;
		} else {
			$i = $xs[$a - 1] + 1;
			$j = $ys[$b - 1] + 1;
		}
		echo $n * ($i - 1) + $j - 1 . PHP_EOL;
	}
}
