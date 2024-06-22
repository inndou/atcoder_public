<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$as = [];

$ans = 0;
while ($stdin = trim(fgets(STDIN))) {
	if($stdin === 'Takahashi') {
		$ans++;
	}
}
echo $ans . PHP_EOL;

