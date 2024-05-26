<?php

[$n] = fscanf(STDIN, "%d");
$lns = [];
while ([$l, $r] = fscanf(STDIN, "%d %d")) {
	$lns[] = [$l, $r];
}

$map_starts = [];
$map_ends = [];
foreach ($lns as $key => $ln_values) {
	$map_starts[$ln_values[0]][] = $key;
	$map_ends[$ln_values[1]][] = $key;
}

$exists = [];
$max = 500000;
$ans = 0;
for($i = 0; $i < $max; $i++) {
	// 開始
	if(isset($map_starts[$i]) === true) {
		foreach ($map_starts[$i] as $start_key) {
			$exist_cur = count($exists);
			$exists[$start_key] = true;
			$ans += $exist_cur;
		}
	}

	// 停止
	if(isset($map_ends[$i]) === true) {
		foreach ($map_ends[$i] as $end_key) {
			unset($exists[$end_key]);
		}
	}
}
echo $ans . PHP_EOL;


