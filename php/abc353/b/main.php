<?php


[$n, $k] = fscanf(STDIN, "%d %d");
$as = explode(' ', trim(fgets(STDIN)));

$empty = $k;
$ans = 0;
foreach ($as as $key => $a) {
	if($empty >= $a) {
		$empty -= $a;
	} else {
		$empty = $k - $a;
		$ans++;
	}
}
$ans++;

echo $ans  . PHP_EOL;

