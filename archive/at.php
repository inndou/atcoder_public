<?php

[$n, $s, $k] = fscanf(STDIN, "%d %d %d");

$sum = 0;
while($stdin = fgets(STDIN)) {
	[$p, $q] = explode(" ", trim($stdin));
	$sum += $p * $q;
}

$ans = $sum;
if($ans < $s) {
	$ans += $k;
}

echo $ans . PHP_EOL;
