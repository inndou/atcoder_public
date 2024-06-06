<?php

[$n] = fscanf(STDIN, "%d");
$ds = [];
while ([$d] = fscanf(STDIN, "%d")) {
	$ds[] = $d;
}

rsort($ds);
$d_prev = PHP_INT_MAX;
$ans = 0;
for($i = 0; $i < $n; $i++) {
	$d = $ds[$i];
	if($d < $d_prev) {
		$ans++;
	}

	$d_prev = $d;
}

echo $ans . PHP_EOL;
