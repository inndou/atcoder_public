<?php

[$n, $m] = fscanf(STDIN, "%d %d");

$ans = 0;
for($i = 0; $i < $n; $i++) {
	$tmp = $i & $m;
	$tmp2 = decbin($tmp);
	$count = substr_count($tmp2, '1');
	$ans += $count;
}

echo $ans % 998244353 . PHP_EOL;

