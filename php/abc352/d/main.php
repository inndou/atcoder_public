<?php


[$n, $k] = fscanf(STDIN, "%d %d");
$p = trim(fgets(STDIN));
$ps = explode(' ', $p);

$value_positions = [];
foreach ($ps as $key => $p) {
	$value_positions[$p] = $key + 1;
}

$ans = PHP_INT_MAX;
for($i = 0; $i < $n - $k + 1; $i++) {
	$targets = range($i + 1, $i + $k); // 外枠の作成

//	$target_positions = [];
//	foreach ($targets as $target) {
//		$target_positions[] = $value_positions[$target];
//	}

	if($i === 0) { // キューもどきを作成
		$target_positions = [];
		foreach ($targets as $target) {
			$target_positions[] = $value_positions[$target];
		}
	} else { // 負荷軽減のためにキューもどきを使う
		array_shift($target_positions);
		$target_positions[] = $value_positions[$i + $k];
	}

	// ik - ilの最小値
	$min = min($target_positions);
	$max = max($target_positions);
	$ans = min($ans, $max - $min);
}

echo $ans . PHP_EOL;
