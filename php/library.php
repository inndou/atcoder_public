<?php

// ベルマンフォード法
function bellmanFord($graph, $start_node, $n) {
	// 初期値
	$distances = array_fill(0, $n, PHP_INT_MAX);

	$distances[$start_node] = 0;

	// 探索
	while (true) {

		// 更新が起こったかどうかを記録する変数
		$update = false;

		// すべての頂点の探索
		for ($node = 0; $node < $n; $node++) {
			// まだ未走査の頂点はスキップする(順番はランダム)
			if ($distances[$node] === PHP_INT_MAX) {
				continue;
			}

			// 隣接する頂点の探索
			foreach ($graph[$node] as $neighbor_node => $cost) {
				// コストの比較
				if ($distances[$neighbor_node] > $distances[$node] + $cost) {
					continue;
				}

				$distances[$neighbor_node] = $distances[$node] + $cost;
				$update = true;
			}
		}

		// 更新が一度も起きなかった場合、終了する
		if ($update === false) {
			break;
		}
	}

	return $distances;
}

// グラフの定義
$n = 5; // 頂点の数
$graph = [
	[1 => 6, 2 => 7],  // 頂点0からのエッジ
	[2 => 8, 3 => 5, 4 => -4], // 頂点1からのエッジ
	[3 => -3, 4 => 9], // 頂点2からのエッジ
	[0 => 2, 2 => 7],  // 頂点3からのエッジ
	[0 => 2, 3 => 7]   // 頂点4からのエッジ
];

$start_node = 0;
$result = bellmanFord($start_node, $graph, $n);

// 結果の出力
echo "最短距離: ";
foreach ($result as $i => $d) {
	echo "頂点{$i}までの距離: " . ($d == PHP_INT_MAX ? "PHP_INT_MAX" : $d) . "\n";
}
