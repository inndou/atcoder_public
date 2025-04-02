<?php

[$n, $m] = fscanf(STDIN, '%d %d');

$uvs = [];
for($i = 0; $i < $m; ++$i) {
	[$u, $v] = fscanf(STDIN, '%d %d');
	$uvs[] = [$u, $v];
}

[$s] = fscanf(STDIN, '%d');
[$k_tmp] = fscanf(STDIN, '%d');
$ts = explode(' ', trim(fgets(STDIN)));



// ワーシャル・フロイド
$dists = array_fill(0, $n, array_fill(0, $n, PHP_INT_MAX));

foreach($uvs as $uv_values) {
	$u = $uv_values[0] - 1;
	$v = $uv_values[1] - 1;
	$dists[$u][$v] = 1;
	$dists[$v][$u] = 1;
}

for($i = 0; $i < count($ts); ++$i) {
	$dists[$i][$i] = 0;
}

for($i = 0; $i < $n; ++$i) {
	for($j = 0; $j < $n; ++$j) {
		for ($k = 0; $k < $n; ++$k) {
			$dists[$i][$j] = min($dists[$i][$j], $dists[$i][$k] + $dists[$k][$j]);
		}
	}
}

$ans = 0;
for($i = 0; $i < $k_tmp; ++$i) {
	if($i === 0) {
		$ans += $dists[$s - 1][$ts[$i] - 1];
	} else {
		$ans += $dists[$ts[$i_prev] - 1][$ts[$i] - 1];
	}
	$i_prev = $i;
}

echo $ans . PHP_EOL;


