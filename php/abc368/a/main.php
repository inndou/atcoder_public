<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $k] = fscanf(STDIN, "%d %d");
$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$pres = array_slice($as, 0, $n - $k);
$cuts = array_slice($as, $n - $k, $k);
$as = array_merge($cuts, $pres);

echo implode(' ', $as) . PHP_EOL;
