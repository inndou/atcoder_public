<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$abs = [];
for($i = 0; $i < $n; $i++) {
	[$a, $b] = array_map('intval', explode(' ', trim(fgets(STDIN))));
	$abs[] = [$a, $b];
}

$cds = [];
for($i = 0; $i < $m; $i++) {
	[$c, $d] = array_map('intval', explode(' ', trim(fgets(STDIN))));
	$cds[] = [$c, $d];
}

for($i = 0; $i < $n; $i++) {
	[$a, $b] = $abs[$i];

	$min = PHP_INT_MAX;
	$pos = null;
	for($j = 0; $j < $m; $j++) {
		[$c, $d] = $cds[$j];

		$manhattan = abs($a - $c) + abs($b - $d);
		if($manhattan < $min) {
			$min = $manhattan;
			$pos = $j;
		}
	}

	echo ($pos + 1) . PHP_EOL;
}


