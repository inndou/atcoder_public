<?php


[$n, $l] = fscanf(STDIN, "%d %d");
$a = trim(fgets(STDIN));
$as = explode(' ', $a);

$ans = 0;
foreach ($as as $key => $a) {
	if ($a >= $l) {
		$ans++;
	}
}

echo $ans . PHP_EOL;



