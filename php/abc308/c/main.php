<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];

$maps = [];
$count = 1;
while ($stdin = trim(fgets(STDIN))) {
	[$a, $b] = array_map('intval', explode(' ', $stdin));
	$maps[$count] = $a / ($a + $b);
	$count++;
}

arsort($maps);

$array_keys = array_keys($maps);
echo implode(' ', $array_keys) . PHP_EOL;
