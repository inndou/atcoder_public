<?php

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ss = str_split($s);
echo $ss[1] . $ss[2] . $ss[0];
echo ' ';
echo $ss[2] . $ss[0] . $ss[1] . PHP_EOL;
