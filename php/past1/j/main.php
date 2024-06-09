<?php

[$h, $w] = fscanf(STDIN, "%d %d");
$maps = [];
while($stdin = trim(fgets(STDIN))) {
	$maps[] = explode(' ', $stdin);
}

$graphs = [];
$count = 0;
$y_dirs = [1, 0, -1, 0];
$x_dirs = [0, 1, 0, -1];
for($i = 0; $i < $h; $i++) {
	for($j = 0; $j < $w; $j++) {
		// 4方向
		for($k = 0; $k <4; $k++) {
			// 範囲外
			if($i + $y_dirs[$k] < 0 || $i + $y_dirs[$k] >= $h || $j + $x_dirs[$k] < 0 || $j + $x_dirs[$k] >= $w) {
				continue;
			}
			if($k === 0) { // 下
				$graphs[$count][$count + $w] = $maps[$i + $y_dirs[$k]][$j + $x_dirs[$k]];
			} else if($k === 1) { // 右
				$graphs[$count][$count + 1] = $maps[$i + $y_dirs[$k]][$j + $x_dirs[$k]];
			} else if($k === 2) { // 上
				$graphs[$count][$count - $w] = $maps[$i + $y_dirs[$k]][$j + $x_dirs[$k]];
			} else if($k === 3) { // 左
				$graphs[$count][$count - 1] = $maps[$i + $y_dirs[$k]][$j + $x_dirs[$k]];
			}
		}
		$count++;
	}
}

// ダイクストラ法
$queue = new SplPriorityQueue();
$dists = [];
$done = [];

// 初期化
$queue->insert($h * ($w - 1), 0);
$dists[$h * ($w - 1)] = 0;

while ($queue->isEmpty() === false) {
	$node = $queue->extract();

	if(isset($done[$node]) === true) {
		continue;
	}
	$done[$node] = true;

	foreach($graphs[$node] as $neighbor_node => $cost) {
		// 探索済み又は
		if(isset($dists[$neighbor_node]) === true && $dists[$neighbor_node] < $dists[$node] + $cost) {
			continue;
		}
		$dists[$neighbor_node] = $dists[$node] + $cost;
		$previous_vertices[$neighbor_node] = $node;
		$queue->insert($neighbor_node, -$dists[$neighbor_node]);
	}
}

$ans = $dists[$h * $w - 1];





































