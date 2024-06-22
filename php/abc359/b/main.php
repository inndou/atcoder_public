<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$a_0 = '';
$a_1 = '';
$ans = 0;
foreach($as as $a) {
	if($a === $a_0) {
		$ans++;
	}
	$a_0 = $a_1;
	$a_1 = $a;
}

echo $ans . PHP_EOL;

