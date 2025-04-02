<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$as = [];
while ($stdin = trim(fgets(STDIN))) {
	$as[] = explode(' ', $stdin);
}

$ans = $as[0][0] - 1;
for($i = 1; $i < $n; $i++) {
	if($ans >= $i) {
		$ans = $as[$ans][$i] - 1;
	} else {
		$ans = $as[$i][$ans] - 1;
	}
}

echo $ans + 1 . PHP_EOL;



