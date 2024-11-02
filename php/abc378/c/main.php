<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$dists = [];
$anss = [];
for($i = 0; $i < $n; $i++) {
	if(isset($dists[$as[$i]])) {
		$anss[] = $dists[$as[$i]];
	} else {
		$anss[] = -1;
	}

	$dists[$as[$i]] = $i + 1;
}
echo implode(' ', $anss) . PHP_EOL;