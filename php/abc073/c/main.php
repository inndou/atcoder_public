<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
$as = [];
while ($stdin = trim(fgets(STDIN))) {
	$as[] = intval($stdin);
}


$dists = [];

$ans = 0;
for($i = 0; $i < $n; $i++) {
	if(isset($dists[$as[$i]])  && $dists[$as[$i]] === false) {
		$dists[$as[$i]] = true;
		$ans--;
	} else {
		$dists[$as[$i]] = false;
		$ans++;
	}
}

echo $ans . PHP_EOL;