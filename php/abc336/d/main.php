<?php

[$n] = fscanf(STDIN, "%d");
$as = explode(' ', trim(fgets(STDIN)));



array_unshift($as, 0);
array_push($as, 0);
$n += 2;

$increases[0] = 0;
for($i = 1; $i < $n; $i++) {
	$increases[$i] = min($increases[$i - 1] + 1, $as[$i]);
}
$decreases[$n - 1] = 0;
for($i = $n - 2; $i > 0; $i--) {
	$decreases[$i] = min($as[$i], $decreases[$i + 1] + 1);
}

$ans = 0;
for($i = 1; $i < $n; $i++) {
	$height = min($increases[$i], $decreases[$i]);
	$ans = max($ans, $height);
}

echo $ans . PHP_EOL;


