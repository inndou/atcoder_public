<?php

[$n, $l, $r] = fscanf(STDIN, "%d %d %d");


$ans = [];
for($i = 0; $i < $l - 1; $i++) {
	$ans[] = $i + 1;
}
for($i = $r - 1; $i >= $l - 1; $i--) {
	$ans[] = $i + 1;
}
for($i = $r; $i < $n; $i++) {
	$ans[] = $i + 1;
}

echo implode(' ', $ans) . PHP_EOL;