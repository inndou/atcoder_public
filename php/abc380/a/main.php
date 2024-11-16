<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ns = str_split($n);
$dist = array_count_values($ns);
if(
	isset($dist[1])
	&& $dist[1] === 1
	&& isset($dist[2])
	&& $dist[2] === 2
	&& isset($dist[3])
	&& $dist[3] === 3) {
	echo 'Yes' . PHP_EOL;
} else {
	echo 'No' . PHP_EOL;
}
