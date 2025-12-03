<?php

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$len = strlen($s);
$mid = intdiv($len, 2);

echo substr($s, 0, $mid) . substr($s, $mid + 1) . PHP_EOL;
