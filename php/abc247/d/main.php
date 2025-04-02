<?php

[$q] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));



$queue = [];
$queries = [];
$index = 0;
while ($stdin = trim(fgets(STDIN))) {
	$queries = explode(' ', $stdin);

	if($queries[0] === '1') {
		$queue[] = [$queries[1], $queries[2]];
	} else {
		$sum = 0;
		$ans_count = $queries[1];
		while($ans_count > 0) {
			[$value, $count] = $queue[$index];
			if($ans_count > $count) {
				$sum += $value * $count;
				$index++;
				$ans_count -= $count;
			} else {
				$sum += $value * $ans_count;
				$queue[$index] = [$value, $count - $ans_count];
				// indexはそのまま
				$ans_count = 0;
			}
		}
		echo $sum . PHP_EOL;
	}
}

