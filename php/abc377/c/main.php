<?php

[$n, $m] = fscanf(STDIN, "%d %d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$abs = [];
$filled = [];
while ($stdin = trim(fgets(STDIN))) {
	[$a, $b] = explode(' ', $stdin);
		$filled[($a) . ":" . ($b)] = true;
	if(1 <= $a + 2 && $a + 2 <= $n && 1 <= $b + 1 && $b + 1 <= $n) {
		$filled[($a + 2) . ":" . ($b + 1)] = true;
	}
	if(1 <= $a + 1 && $a + 1 <= $n && 1 <= $b + 2 && $b + 2 <= $n) {
		$filled[($a + 1) . ":" . ($b + 2)] = true;
	}
	if(1 <= $a - 1 && $a - 1 <= $n && 1 <= $b + 2 && $b + 2 <= $n) {
		$filled[($a - 1) . ":" . ($b + 2)] = true;
	}
	if(1 <= $a - 2 && $a - 2 <= $n && 1 <= $b + 1 && $b + 1 <= $n) {
		$filled[($a - 2) . ":" . ($b + 1)] = true;
	}
	if(1 <= $a - 2 && $a - 2 <= $n && 1 <= $b - 1 && $b - 1 <= $n) {
		$filled[($a - 2) . ":" . ($b - 1)] = true;
	}
	if(1 <= $a - 1 && $a - 1 <= $n && 1 <= $b - 2 && $b - 2 <= $n) {
		$filled[($a - 1) . ":" . ($b - 2)] = true;
	}
	if(1 <= $a + 1 && $a + 1 <= $n && 1 <= $b - 2 && $b - 2 <= $n) {
		$filled[($a + 1) . ":" . ($b - 2)] = true;
	}
	if(1 <= $a + 2 && $a + 2 <= $n && 1 <= $b - 1 && $b - 1 <= $n) {
		$filled[($a + 2) . ":" . ($b - 1)] = true;
	}
}
ksort($filled);
echo $n * $n - count($filled) . PHP_EOL;



