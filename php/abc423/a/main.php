<?php

//[$n] = fscanf(STDIN, "%d");
[$x, $c] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


//$ans = $x % (1000 + $c);
echo intdiv($x, 1000 + $c) * 1000 . PHP_EOL;
