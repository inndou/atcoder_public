<?php

[$n, $m] = fscanf(STDIN, "%d %d");

$uvc = [];
while ($stdin = trim(fgets(STDIN))) {
	$uvc[] = explode(' ', $stdin);
}

$graphs = [];
foreach ($uvc as $key => $uvc_values) {
	$graphs[$uvc_values[0]][$uvc_values[1]] = $uvc_values[2];
}


// 距離を最大値で埋める
$dists = [];
for($x = 0; $x < $n; $x++) {
	for ($y = 0; $y < $n; $y++) {
		$dists[$x][$y] = PHP_INT_MAX;
	}
}

// グラフの辺を書き込み
foreach ($graphs as $from => $to_costs) {
	foreach ($to_costs as $to => $cost) {
		$dists[$from][$to] = $cost;
	}
}

// 距離の対角線を0にする
for($x = 0; $x < $n; $x++) {
	$dists[$x][$x] = 0;
}

// ワーシャル・フロイド法
for($i = 0; $i < $n; $i++) {
	for($x = 0; $x < $n; $x++) {
		for($y = 0; $y < $n; $y++) {
			$dists[$x][$y] = min($dists[$x][$y], $dists[$x][$i] + $dists[$i][$y]);
		}
	}
}

$ans = 0;
for($x = 0; $x < $n; $x++) {
	for ($y = 0; $y < $n; $y++) {
		$ans += $dists[$x][$y];
	}
}

echo $ans . PHP_EOL;