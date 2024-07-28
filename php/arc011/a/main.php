<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m, $N] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ans = $N;
while (true) {
	$add_cur = intdiv($N, $n) * $m;
	$rest_cur = $N % $n;
	$ans += $add_cur;
	$N = $add_cur + $rest_cur;

	if($N < $n) {
		break;
	}
}

echo $ans . PHP_EOL;
