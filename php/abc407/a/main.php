<?php

//[$n] = fscanf(STDIN, "%d");
[$a, $b] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

echo intval(round($a / $b)) . PHP_EOL;
