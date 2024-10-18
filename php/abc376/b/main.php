<?php

[$n, $q] = fscanf(STDIN, "%d %d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));


$left_pos = 1;
$right_pos = 2;
$ans = 0;
while ($stdin = trim(fgets(STDIN))) {
	$queries = explode(' ', $stdin);

	$target = intval($queries[1]);
	if($queries[0] === 'L') {
		if(
			$left_pos < $target && $target < $right_pos
			|| $right_pos < $target && $target < $left_pos
		) {
			$ans += abs($left_pos - $target);
		} else {
			if(
				$left_pos < $target && $right_pos < $target && $left_pos < $right_pos // big
			) {
				$ans += abs($left_pos - $target + $n);
			} else if($left_pos > $target && $right_pos > $target && $left_pos > $right_pos // small
			) {
				$ans += abs($left_pos - $target - $n);
			} else { // small
				$ans += abs($left_pos - $target);
			}
		}
		$left_pos = $target;
	} else { // move right
		if(
			$left_pos < $target && $target < $right_pos
			|| $right_pos < $target && $target < $left_pos
		) {
			$ans += abs($right_pos - $target);
		} else {
			if(
				$left_pos < $target && $right_pos < $target && $left_pos > $right_pos // big

			) {
				$ans += abs($right_pos - $target + $n);
			} else if(
				$left_pos > $target && $right_pos > $target && $left_pos < $right_pos // small
			) {
				$ans += abs($right_pos - $target - $n);
			} else { // small
				$ans += abs($right_pos - $target);
			}
		}
		$right_pos = $target;
	}
}
echo $ans . PHP_EOL;

