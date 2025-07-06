<?php

//[$n] = fscanf(STDIN, "%d");
[$h, $w, $k] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$maps = [];
while ($stdin = trim(fgets(STDIN))) {
	$maps[] = str_split($stdin);
}

$xs = [0, 1, 0, -1];
$ys = [1, 0, -1, 0];

// anki

// DFD
$ans = 0;
function search(int $y,  int $x, array $visited) {
	global $h, $w, $to, $dps, $adjacent_xs, $adjacent_ys, $aware;

	// 再帰完了条件
	// 範囲外
	if ($y < 0 || $y >= $h || $x < 0 || $x >= $w) {
		return;
	}
	// 障害物
	if ($dps[$y][$x] === '#') {
		return;
	}
	// 探索済み
	if (
		isset($visited["{$y}:{$x}"]) === true
		&& $visited["{$y}:{$x}"] === true
	) {
		return;
	}
	// 距離の測定
//	if (abs($x - $start_x) + abs($y - $start_y) >= $k) {
	if(count($visited) >= $to) {
		$aware++;
		return;
	}

	$visited["{$y}:{$x}"] = true;

	for ($m = 0; $m < 4; $m++) {
		$neighbor_y = $y + $adjacent_ys[$m];
		$neighbor_x = $x + $adjacent_xs[$m];

		search($neighbor_y, $neighbor_x, $visited);

//		unset($visited["{$neighbor_y}:{$neighbor_x}"]);
	}
}

for($i = 0; $i < $h; $i++) {
	for($j = 0; $j < $w; $j++) {
		search($i, $j, []);
	}
}

echo $ans . PHP_EOL;

//$ans = 0;
//for($i = 0; $i < $h; $i++) {
//	for ($j = 0; $j < $w; $j++) {
//
//		$start_y = $i;
//		$start_x = $j;
//
//		// 障害物
//		if ($maps[$start_y][$start_x] === '#') {
//			continue;
//		}
//
//		$queue = new SplQueue();
//		$chains = [];
//		$queue->enqueue([$start_y, $start_x, $chains]);
//
//		while ($queue->isEmpty() === false) {
//			$nodes = $queue->dequeue();
//
//			for ($m = 0; $m < 4; $m++) {
//				$neighbor_y = $nodes[0] + $ys[$m];
//				$neighbor_x = $nodes[1] + $xs[$m];
//				$chains = $nodes[2];
//
//				// 範囲外
//				if ($neighbor_y < 0 || $neighbor_y >= $h || $neighbor_x < 0 || $neighbor_x >= $w) {
//					continue;
//				}
//
//				// 探索済み
//				if (
//					isset($chains[$neighbor_y][$neighbor_x]) === true
//					&& $chains[$neighbor_y][$neighbor_x] === true
//				) {
//					continue;
//				}
//
//				// 障害物
//				if ($maps[$neighbor_y][$neighbor_x] === '#') {
//					continue;
//				}
//
//				// 距離の測定
//				if (abs($neighbor_x - $start_x) + abs($neighbor_y - $start_y) >= $k) {
//					$ans++;
//					continue;
//				}
//
//				$chains[$neighbor_y][$neighbor_x] = true;
//				$queue->enqueue([$neighbor_y, $neighbor_x, $chains]);
//			}
//		}
//	}
//}
//echo $ans . PHP_EOL;
