<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));

$s_max = 0;
$ss = [];
while ($stdin = trim(fgets(STDIN))) {
	$ss[] = $stdin;
	$s_max = max($s_max, strlen($stdin));
}

for($i = 0; $i < $s_max; $i++) {
	$line = '';
	for($j = 0; $j < $n; $j++) {
		if(isset($ss[$j][$i])) {
			$line = $ss[$j][$i] . $line;
		} else {
			$line = '*' . $line;
		}
	}
	echo rtrim($line, '*') . PHP_EOL;
}




