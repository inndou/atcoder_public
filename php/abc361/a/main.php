<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $k, $x] = fscanf(STDIN, "%d %d %d");
$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$anss = [];
for($i = 0; $i < $n; $i++) {
	$anss[] = $as[$i];
	if ($i === $k - 1) {
		$anss[] = $x;
	}
}

echo implode(' ', $anss) . PHP_EOL;
