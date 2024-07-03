<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$cs = str_split(trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$dists[-1] = 0;
$red_count = 0;
for($i = 0; $i < $n; $i++) {
	if($cs[$i] === 'R') {
		$red_count++;
		$dists[$i] = $dists[$i - 1];
	} else if($cs[$i] === 'W') {
		$dists[$i] = $dists[$i - 1] + 1;
	}
}

echo $dists[$red_count - 1] . PHP_EOL;

