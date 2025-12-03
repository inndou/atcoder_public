<?php

[$h, $w] = fscanf(STDIN, "%d %d");
$maps = [];
while ($stdin = trim(fgets(STDIN))) {
	$maps[] = str_split($stdin);
}

$dir_ys = [1, 0, -1, 0];
$dir_xs = [0, 1, 0, -1];

// 初期値
$marks = array_fill(0, $h, array_fill(0, $w, false));
for($i = 0; $i < $h; $i++) {
	for($j = 0; $j < $w; $j++) {
		if($maps[$i][$j] === 's') {
			$y_start = $i;
			$x_start = $j;
		}
	}
}
recurse($y_start, $x_start);
echo 'No' . PHP_EOL;

function recurse($y_prev, $x_prev) {
	global $w, $h, $dir_ys, $dir_xs, $marks, $horizontal_walls;

	$marks[$y_prev][$x_prev] = true;
	// 再帰完了条件

	for($i = 0; $i < 4; $i++) {
		$y_cur = $y_prev + $dir_ys[$i];
		$x_cur = $x_prev + $dir_xs[$i];

		// マップの外
		if($y_cur < 0 || $h <= $y_cur || $x_cur < 0 || $w <= $x_cur) {
			continue;
		}

		// 塀
		if($horizontal_walls[$y_cur][$x_cur] === '#') {
			continue;
		}

		// 探索済み
		if($marks[$y_cur][$x_cur] === true) {
			continue;
		}

		// ゴール
		if($horizontal_walls[$y_cur][$x_cur] === 'g') {
			echo 'Yes' . PHP_EOL;
			exit;
		}

		// 未探索
		recurse($y_cur, $x_cur);
	}
}







