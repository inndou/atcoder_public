<?php


[$h, $w, $k] = fscanf(STDIN, "%d %d %d");
$maps = [];
while ($stdin = trim(fgets(STDIN))) {
	$maps[] = str_split($stdin);
}

$hoge = '';

// 横の判断
$ans = PHP_INT_MAX;
for($i = 0; $i < $h; $i++) {
	$queue = new SplQueue();
	$x_count = 0;
	$dot_count = 0;
	$o_count = 0;
	for($j = 0; $j < $w; $j++) {
		$in_point = $maps[$i][$j];
		// マークのカウント
		if($in_point === 'x') {
			$x_count++;
		}
		if($in_point === '.') {
			$dot_count++;
		}
		if($in_point === 'o') {
			$o_count++;
		}

		$queue->enqueue($in_point);
		if($j + 1 < $k) {
			continue;
		}

		if($j + 1 > $k) {
			$out_point = $queue->dequeue();
			// マークのカウント
			if ($out_point === 'x') {
				$x_count--;
			}
			if ($out_point === '.') {
				$dot_count--;
			}
			if ($out_point === 'o') {
				$o_count--;
			}
		}

		// 現在の集計
		if($x_count > 0) {
			continue;
		}
		if($dot_count >= 0) {
			$ans = min($ans, $dot_count);
		}
	}
}

for($j = 0; $j < $w; $j++) {
	$queue = new SplQueue();
	$x_count = 0;
	$dot_count = 0;
	$o_count = 0;
	for($i = 0; $i < $h; $i++) {
		$in_point = $maps[$i][$j];
		// マークのカウント
		if ($in_point === 'x') {
			$x_count++;
		}
		if ($in_point === '.') {
			$dot_count++;
		}
		if ($in_point === 'o') {
			$o_count++;
		}

		$queue->enqueue($in_point);
		if ($i + 1 < $k) {
			continue;
		}

		if ($i + 1 > $k) {
			$out_point = $queue->dequeue();
			// マークのカウント
			if ($out_point === 'x') {
				$x_count--;
			}
			if ($out_point === '.') {
				$dot_count--;
			}
			if ($out_point === 'o') {
				$o_count--;
			}
		}

		// 現在の集計
		if ($x_count > 0) {
			continue;
		}
		if ($dot_count >= 0) {
			$ans = min($ans, $dot_count);
		}
	}
}

if($ans === PHP_INT_MAX) {
	$ans = -1;
}

echo $ans . PHP_EOL;


