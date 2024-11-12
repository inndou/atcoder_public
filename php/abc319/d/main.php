<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
$ls = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

// 最小
echo (array_sum($ls) + $n * 1 - $m) . PHP_EOL;
// 最大は無限

$ans = 0;
$line = 0;
for($i = 0; $i < $n; $m++) {
	$line += $ls[$i] + 1;
	if($line - 1 > $m) {
		$line -= $ls[$i] + 1;
	}

}


