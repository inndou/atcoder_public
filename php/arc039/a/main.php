<?php

//[$n] = fscanf(STDIN, "%d");
[$a, $b] = fscanf(STDIN, "%s %s");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ans = PHP_INT_MIN;
//if($a > $b) {
	for ($i = 0; $i < 3; $i++) {
		$a_tmp = substr_replace($a, 9, $i, 1);
		$ans = max($ans, $a_tmp - $b);
	}
	for ($j = 0; $j < 3; $j++) {
		if($j === 0) {
			$b_tmp = substr_replace($b, 1, 0, 1);
		} else {
			$b_tmp = substr_replace($b, 0, $j, 1);
		}
		$ans = max($ans, $a - $b_tmp);
	}
//} else {
//	for ($i = 0; $i < 3; $i++) {
//		if($i === 0) continue;
//		$a_tmp  =substr_replace($a, 0, $i, 1);
//		$ans = max($ans, $b - $a_tmp);
//	}
//	for ($j = 0; $j < 3; $j++) {
//		$b_tmp  =substr_replace($b, 9, $j, 1);
//		$ans = max($ans, $b - $a_tmp);
//	}
//}

echo $ans . PHP_EOL;

