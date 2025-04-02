<?php

//[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ans = 0;
$count = 1;
while ($stdin = trim(fgets(STDIN))) {
	if(strlen($stdin) === $count) {
		$ans++;
	}
	$count++;
}

echo $ans . PHP_EOL;