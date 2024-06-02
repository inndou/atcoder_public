<?php
[$n, $m] = fscanf(STDIN, "%d %d");

$uvc = [];
while ($stdin = trim(fgets(STDIN))) {
	$uvc[] = explode(' ', $stdin);
}

$graphs = [];
foreach ($uvc as $key => $uvc_values) {
	$graphs[$uvc_values[0]][$uvc_values[1]] = $uvc_values[2];
	$graphs[$uvc_values[1]][$uvc_values[0]] = $uvc_values[2];
}

// 無向グラフの作成

// 頂点が存在しない場合は空の配列を入れる
for ($i = 0; $i < $n; $i++) {
	if (!isset($graphs[$i])) {
		$graphs[$i] = [];
	}
}

// 結ぶ辺をヒープにいれる
$queue = new SplPriorityQueue();
foreach ($graphs[0] as $to => $cost) {
	$queue->insert([$to, $cost], -$cost);
}

// マークをfalseで埋める
$marks = array_fill(0, $n, false);

// 初期値
$marks[0] = true;
$mark_count = 1;

$ans = 0;
while ($mark_count < $n) {
	[$to, $cost] = $queue->extract();

	// 頂点がマーク済み
	if ($marks[$to] === true) {
		continue;
	}
	$marks[$to] = true;
	$mark_count++;

	$ans += $cost;

	// マーク
	foreach ($graphs[$to] as $to_to => $to_cost) {
		// 繋がる頂点がマーク済み
		if ($marks[$to_to] === true) {
			continue;
		}

		// 未マーク
		$queue->insert([$to_to, $to_cost], -$to_cost);
	}
}

echo $ans . PHP_EOL;