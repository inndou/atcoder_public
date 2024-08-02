<?php

[$n] = fscanf(STDIN, "%d");
[$s] = fscanf(STDIN, "%s");
[$q] = fscanf(STDIN, "%d");

//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];

$prefix = substr($s, 0, $n);
$suffix = substr($s, $n, 2 * $n);
$is_prefix_first = true;

for($i = 0; $i < $q; $i++){
	$stdin = trim(fgets(STDIN));
	$queries = array_map('intval', explode(' ', $stdin));
	if($queries[0] === 1) {
		$a = $queries[1];
		$b = $queries[2];

		if($b - 1 < $n){
			if($is_prefix_first === true){
				$tmp = $prefix[$a - 1];
				$prefix[$a - 1] = $prefix[$b - 1];
				$prefix[$b - 1] = $tmp;
			} else {
				$tmp = $suffix[$a - 1];
				$suffix[$a - 1] = $suffix[$b - 1];
				$suffix[$b - 1] = $tmp;
			}
		} else if($a - 1 >= $n) {
			$a = $a - $n;
			$b = $b - $n;
			if($is_prefix_first === false){
				$tmp = $prefix[$a - 1];
				$prefix[$a - 1] = $prefix[$b - 1];
				$prefix[$b - 1] = $tmp;
			} else {
				$tmp = $suffix[$a - 1];
				$suffix[$a - 1] = $suffix[$b - 1];
				$suffix[$b - 1] = $tmp;
			}
		} else {
			if($a > $b) {
				$a = $a - $n;
			} else {
				$b = $b - $n;
			}
			if($is_prefix_first === true){
				$tmp = $prefix[$a - 1];
				$prefix[$a - 1] = $suffix[$b - 1];
				$suffix[$b - 1] = $tmp;
			} else {
				$tmp = $suffix[$a - 1];
				$suffix[$a - 1] = $prefix[$b - 1];
				$prefix[$b - 1] = $tmp;

			}
		}

	} else {
		$is_prefix_first = !$is_prefix_first;
	}
}

if($is_prefix_first === true){
	echo $prefix . $suffix . PHP_EOL;
} else {
	echo $suffix . $prefix . PHP_EOL;
}

