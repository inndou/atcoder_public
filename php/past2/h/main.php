<?php

[$n, $m] = fscanf(STDIN, "%d %d");

$maps = [];
while ($stdin = trim(fgets(STDIN))) {
	$maps[] = str_split($stdin);
}

$costs = [];
$starts = []; // 実際は初期値は使用されない
$goals = [];
$ans = PHP_INT_MAX;
for($i = 0; $i <= 10; $i++) {
	foreach ($maps as $y => $map_values) {
		foreach ($map_values as $x => $value ){
			if ($i === 0 && $value === 'S') {
				$start_nexts[] = [$y, $x];
				$costs[$y][$x] = 0;
				break 2;
			}

			if ($value === (string)$i || ($i === 10 && $value === 'G')) {
				foreach($starts as $start_values) {
					$start_y = $start_values[0];
					$start_x = $start_values[1];
					$manhattan_distance = abs($start_y - $y) + abs($start_x - $x);
					if(isset($costs[$y][$x])  === true) {
						$costs[$y][$x] = min($costs[$y][$x], $costs[$start_values[0]][$start_values[1]] + $manhattan_distance);
					} else {
						$costs[$y][$x] = $costs[$start_values[0]][$start_values[1]] + $manhattan_distance;
						$start_nexts[] = [$y, $x]; // 初回のみ
					}
				}

				if($value === 'G') {
					$goals[] = [$y, $x];
				}
			}
		}
	}

	$starts = $start_nexts;
	$start_nexts = [];
}

if(isset($costs[$goals[0][0]][$goals[0][1]])=== true) {
	echo $costs[$goals[0][0]][$goals[0][1]] . PHP_EOL;
} else {
	echo '-1' . PHP_EOL;
}







//$dir_ys = [1, 0, -1, 0];
//$dir_xs = [0, 1, 0, -1];
//
//$next_starts = [];
//$mins = [];
//for($i = 0; $i <= 9; $i++) { // S1~9
//	// スタート地点を探す(初回のみ)
//	if ($i === 0) {
//		for ($y = 0; $y < $n; $y++) {
//			for ($x = 0; $x < $m; $x++) {
//				if ($maps[$y][$x] === 'S') {
//					$start_y = $y;
//					$start_x = $x;
//				}
//			}
//		}
//		$next_starts = [$start_y, $start_x];
//	}
//
//	foreach ($next_starts as $next_start) {
//		$queue = new SplQueue();
//		$dists = array_fill(0, $n, array_fill(0, $m, -1));
//
//		$start_y = $next_start[0];
//		$start_x = $next_start[1];
//		$queue->enqueue([$start_y, $start_x]);
//		$dists[$start_y][$start_x] = 0;
//		$next_starts = [];
//
//		while ($queue->isEmpty() === false) {
//			$nodes = $queue->dequeue();
//
//			$y = $nodes[0];
//			$x = $nodes[1];
//
//			for ($j = 0; $j < 4; $j++) { // 4方向
//				$next_y = $y + $dir_ys[$j];
//				$next_x = $x + $dir_xs[$j];
//
//				// 端っこ
//				if ($next_y < 0 || $next_y >= $n || $next_x < 0 || $next_x >= $m) {
//					continue;
//				}
//
//				// 既に訪問ずみ
//				if ($dists[$next_y][$next_x] !== -1) {
//					continue;
//				}
//
//				$queue->enqueue([$next_y, $next_x]);
//				if ($dists[$y][$x] === -1) {
//					$dists[$next_y][$next_x] = 1;
//				} else {
//					$dists[$next_y][$next_x] = $dists[$y][$x] + 1;
//				}
//				if ($maps[$next_y][$next_x] == ($i + 1)) { // TODO ゴールが複数
//					$next_starts[] = [$next_y, $next_x];
//					$mins[] = $dists[$next_y][$next_x];
//				}
//			}
//		}
//	}
//}

