<?php

[$x] = fscanf(STDIN, "%f");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


echo rtrim(rtrim(number_format($x, 3), '0'), '.') . PHP_EOL;


