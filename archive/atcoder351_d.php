<?php

fscanf(STDIN, "%d %d", $h, $w);

$maps = [];
$global_visiteds = [];
for($i = 0; $i < $h; $i++) {
	$maps[] = str_split(trim(fgets(STDIN)), 1);
	$global_visiteds[] = array_fill(0, $w, false);
}

$dir_ys = [1, 0, -1, 0];
$dir_xs = [0, 1, 0, -1];
$max = 0;

for($hc = 0; $hc < $h; $hc++) {
	for ($wc = 0; $wc < $w; $wc++) {
		$ans = [];
		$queue = new SplQueue();
		$local_visiteds = [];

		$queue->enqueue([$hc, $wc]); // TODO 仮にスタート地点
		$local_visiteds[$hc][$wc] = true;

		while ($queue->isEmpty() === false) {
			$starts = $queue->dequeue();

			// 自身が磁石
			if ($maps[$starts[0]][$starts[1]] === '#') {
				continue;
			}

			// 4方向が磁石
			$has_magnet = false;
			for ($i = 0; $i < 4; $i++) {
				$dir_y = $starts[0] + $dir_ys[$i];
				$dir_x = $starts[1] + $dir_xs[$i];

				// 範囲
				if ($dir_y < 0 || $dir_y >= $h || $dir_x < 0 || $dir_x >= $w) {
					continue;
				}

				// 磁石
				if ($maps[$dir_y][$dir_x] === '#') {
					$has_magnet = true;
					break;
				}
			}

			if ($has_magnet === true) {
				continue;
			}

			// 4方向の探索
			for ($i = 0; $i < 4; $i++) {
				$dir_y = $starts[0] + $dir_ys[$i];
				$dir_x = $starts[1] + $dir_xs[$i];

				// 範囲
				if ($dir_y < 0 || $dir_y >= $h || $dir_x < 0 || $dir_x >= $w) {
					continue;
				}

				// 探索済み
				if (isset($local_visiteds[$dir_y][$dir_x])) {
					continue;
				}

				$local_visiteds[$dir_y][$dir_x] = true;
				$queue->enqueue([$dir_y, $dir_x]);
				$ans["{$dir_y}:{$dir_x}"] = true;
			}
		}

		$max = max(count($ans) + 1, $max); // 自身の値を必ず含む
	}
}
echo $max . PHP_EOL;











