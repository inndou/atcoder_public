<?php

//[$n] = fscanf(STDIN, "%d");
[$l, $r] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

echo $r - $l + 1 . PHP_EOL;
