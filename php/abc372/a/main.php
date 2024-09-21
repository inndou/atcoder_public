<?php

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {

//	$as[] = explode(' ', $stdin);
//}

echo str_replace('.', '', $s) . PHP_EOL;
