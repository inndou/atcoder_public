<?php

[$n, $c] = fscanf(STDIN, "%d %d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$ts = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$ans = 0;
$time_before = -PHP_INT_MAX;
for($i = 0; $i < $n; $i++) {
	if($ts[$i] - $time_before  >= $c) {
		$ans++;
		$time_before = $ts[$i];
	}
}

echo $ans . PHP_EOL;

