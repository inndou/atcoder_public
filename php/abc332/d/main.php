<?php
[$h, $w] = fscanf(STDIN, "%d %d");
$map_as = [];
for($i = 0; $i < $h; $i++){
	$map_as[] = explode(' ', trim(fgets(STDIN)));
}
$map_bs = [];
for($j = 0; $j < $h; $j++){
	$map_bs[] = explode(' ', trim(fgets(STDIN)));
}


// map_bsの幅優先探索
$queue = new SplQueue();
$dists = []; // TODO

// 初期値
$queue->enqueue($map_bs);
$dists[serialize($map_bs)] = 0;

$hoge = pow(5, 5);

while ($queue->isEmpty() === false) {
	$maps = $queue->dequeue();
	$dist = $dists[serialize($maps)];

	// 完了条件
	if (serialize($map_as) === serialize($maps)) {
		echo $dist . PHP_EOL;
		exit;
	}

	// 上下の入れ替え
	for ($i = 0; $i < $h - 1; $i++) {
		$map_tmps = $maps;
		$map_tmps[$i] = $maps[$i + 1];
		$map_tmps[$i + 1] = $maps[$i];

		if(isset($dists[serialize($map_tmps)]) === true && $dists[serialize($map_tmps)] !== 0) {
			continue;
		}
		$queue->enqueue($map_tmps);
		$dists[serialize($map_tmps)] = $dist + 1;
	}

	// 左右の入れ替え
	for ($i = 0; $i < $w - 1; $i++) {
		$map_tmps = $maps;

		foreach ($map_tmps as $key => $map_tmp) {
			$map_tmp_tmp = $map_tmp[$i];
			$map_tmp[$i] = $map_tmp[$i + 1];
			$map_tmp[$i + 1] = $map_tmp_tmp;
			$map_tmps[$key] = $map_tmp;
		}
		if(isset($dists[serialize($map_tmps)]) === true && $dists[serialize($map_tmps)] !== 0) {
			continue;
		}

		$queue->enqueue($map_tmps);
		$dists[serialize($map_tmps)] = $dist + 1;
	}
}

echo '-1' . PHP_EOL;





















































