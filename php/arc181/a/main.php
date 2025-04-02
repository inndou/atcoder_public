<?php

[$t] = fscanf(STDIN, "%d");

for($i = 0; $i < $t; $i++) {
	[$n] = fscanf(STDIN, "%d");
	$ps = array_map('intval', explode(' ', trim(fgets(STDIN))));

	$queue = new SplPriorityQueue();
	$queue->insert(0, 0); // 初期値

	// 順番のパターン
	$is_complete = true;
	$is_partial = false;
	foreach($ps as $key => $p) {
		// 完璧順
		if($key + 1 != $p) {
			$is_complete = false;
		}

		// 1回 全部埋まっている
		if($key + 1 == $p && $queue->top() + 1 == $p) {
			$is_partial = true;
		}

		$queue->insert($p, $p);
	}

	if($is_complete) {
		echo '0' . PHP_EOL;
	} elseif($is_partial) {
		echo '1' . PHP_EOL;
	} else {
		if($ps[0] == $n && $ps[$n - 1] == 1) {
			echo '3' . PHP_EOL;
		} else {
			echo '2' . PHP_EOL;
		}
	}
}




