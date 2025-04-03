<?php

// 未実装

[$n, $m] = fscanf(STDIN, "%d %d");
$abcs = [];
$graphs = [];
$branch_origins = [];
while ([$a, $b, $c] = fscanf(STDIN, "%d %d %d")) {
	$abcs = [$a, $b, $c];
	$graphs[$a][$b] = $c;
	$graphs[$b][$a] = $c;
	$keys = [$a, $b];
	sort($keys);
	$key = implode(":",$keys);
	$branch_origins[$key] = false;
}

// TODO 1~10^5の初期値
function hoge($node_prev, $node_cur, $value_cur) {
	global $graphs, $trees, $visiteds;

	// 再帰完了城家
	if($value_cur < 0) {
		return;
	}

	if($node_prev != 0) { // 最初のノードはスキップ
		$keys = [$node_prev, $node_cur];
		sort($keys);
		$key = implode(":", $keys);
		if ($trees[$key] === true) {
			return;
		}
		$trees[$key] = true;
	}
	$visiteds[$node_cur] = $value_cur;

	foreach ($graphs[$node_cur] as $node_neigh => $value_neigh) {
		countHouse($node_cur, $node_neigh, $value_neigh - $value_cur);
	}
}


for($i = 1; $i <= $n; $i++) {
	$visiteds = array_fill(1, $n, -1);
	$branches = $branch_origins;

	countHouse(0, 1, $i);

	if (in_array(false, $branches) === false) {
		ksort($visiteds);
		foreach ($visiteds as $node => $value) {
			echo $value . PHP_EOL;
		}
		exit;
	}
}














































