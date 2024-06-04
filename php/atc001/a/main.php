<?php

// [$n] = fscanf(STDIN, "%d %d");
[$r, $c] = fscanf(STDIN, "%d %d");
[$sy, $sx] = fscanf(STDIN, "%d %d");
[$gy, $gx] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$maps = [];
while ($stdin = trim(fgets(STDIN))) {
	$maps[] = str_split($stdin);
}

$sy--;
$sx--;
$gy--;
$gx--;

$dir_ys = [1, 0, -1, 0];
$dir_xs = [0, 1, 0, -1];

$queue = new SplQueue();
$dists = array_fill(0, $r, array_fill(0, $c, -1));

$queue->enqueue([$sy, $sx]);
$dists[$sy][$sx] = 0;

while (!$queue->isEmpty()) {
	[$sy, $sx] = $queue->dequeue();

	// ゴールかどうか
	if($sy ==  $gy && $sx == $gx) {
		echo $dists[$sy][$sx] . PHP_EOL;
		break;
	}

	for($i = 0; $i < 4; $i++) {
		$dir_y = $dir_ys[$i];
		$dir_x = $dir_xs[$i];

		// 探索済みかどうか
		if($dists[$sy + $dir_y][$sx + $dir_x] > 0) {
			continue;
		}

		// 埋まっているかどうか
		if($maps[$sy + $dir_y][$sx + $dir_x] === "#") {
			continue;
		}

		$queue->enqueue([$sy + $dir_y, $sx + $dir_x]);
		$dists[$sy + $dir_y][$sx + $dir_x] = $dists[$sy][$sx] + 1;
	}
}

