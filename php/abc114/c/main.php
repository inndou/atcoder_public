<?php

 [$n] = fscanf(STDIN, "%d %d");
// [$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$n357 = [3, 5, 7];


$ans = 0;
$tests = [];
function n357($c, $s) {
	global $n, $close_sum, $n357, $tests;
	// 再帰完了条件
	if($s <= $n) {
		if(
			strpos($s, '3') !== false
			&& strpos($s, '5') !== false
			&& strpos($s, '7') !== false
		) {
			$close_sum++;
//			$tests[] = $s;
		}
	}

	if($c == 0) {
		return;
	}

	foreach ($n357 as $i) {
		n357($c - 1, $s . $i);
	}
}

n357(strlen($n), '');
echo $ans . PHP_EOL;