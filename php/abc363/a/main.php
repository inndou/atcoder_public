<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

if($n <= 99) {
	echo (100 - $n) . PHP_EOL;
} else if($n <= 199) {
	echo (200 - $n) . PHP_EOL;
} else if($n <= 299) {
	echo (300 - $n) . PHP_EOL;
} else {
	echo (400 - $n) . PHP_EOL;
}




