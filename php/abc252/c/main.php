<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$ss = [];
while ($stdin = trim(fgets(STDIN))) {
	$ss[] = str_split($stdin);
}

$dists = array_fill(0, 10, array_fill(0, 10, 0));
$dist_maxs = [];
for($i = 0; $i < 10; $i++) {
	foreach ($ss as $s_values) {
		foreach ($s_values as $key => $s_value) {
			if($s_value == $i) {
				$dists[$i][$key]++;
			}
		}
	}
	$dist_maxs[$i] = max($dists[$i]);
}

$dist_min = min($dist_maxs);

$ans = PHP_INT_MAX;
for($i = 0; $i < 10; $i++) {
	if($dist_maxs[$i] != $dist_min) {
		continue;
	}

	for($j = 9; $j >= 0; $j--) {
		if($dists[$i][$j] == $dist_min) {
			$ans = min($ans, $j);
			break;
		}
	}
}

echo (($dist_min - 1) * 10 + $ans) . PHP_EOL;





