<?php

[$n, $x] = fscanf(STDIN, "%d %d");
$ss = explode(' ', trim(fgets(STDIN)));

$ans = 0;
foreach($ss as $s) {
	if($s <= $x) {
		$ans++;
	}
}

echo $ans . PHP_EOL;