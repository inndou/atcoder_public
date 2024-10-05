<?php

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

if(preg_match('/san$/', $s)) {
	echo 'Yes' . PHP_EOL;
} else {
	echo 'No' . PHP_EOL;
}