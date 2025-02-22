<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];

$dists = [];
while ($stdin = trim(fgets(STDIN))) {
	$dists[$stdin] = strlen($stdin);
}

asort($dists);
$ans = array_keys($dists);
echo implode('', $ans) . PHP_EOL;