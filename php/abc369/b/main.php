<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));

$ass = [];
$ans = 0;
$l = -1;
$r = -1;
while ($stdin = trim(fgets(STDIN))) {
	[$a, $s] = explode(' ', $stdin);

	if($s === 'L') {
		if($l !== -1) {
			$ans += abs($l - $a);
		}
		$l = $a;
	} else {
		if($r !== -1) {
			$ans += abs($r - $a);
		}
		$r = $a;
	}
}

echo $ans . PHP_EOL;
