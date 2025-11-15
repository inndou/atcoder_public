<?php

//[$n] = fscanf(STDIN, "%d");
$as = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

rsort($as);

echo implode("", $as) . PHP_EOL;

