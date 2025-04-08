<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $x, $y] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];

$graphs = [];
while ($stdin = trim(fgets(STDIN))) {
	[$u, $v] = explode(' ', $stdin);
	$graphs[$u - 1][] = $v - 1;
	$graphs[$v - 1][] = $u - 1;
}

$visited = array_fill(0, $n, false);
$visited[$x - 1] = true;
$routes = [$x - 1];
search($x - 1, $routes);

function search(int $node, array &$routes) {
	global $graphs, $visited, $n, $x_centers, $y_centers;

	// 再帰完了条件
	if($node === $y_centers - 1) {
		$routes = array_map(fn($x) => $x + 1, $routes);
		echo implode(' ', $routes) . PHP_EOL;
		exit;
	}


	foreach ($graphs[$node] as $neighbor_node) {
		// 探索済み
		if($visited[$neighbor_node] === true) {
			continue;
		}

		$visited[$neighbor_node] = true;

		array_push($routes, $neighbor_node);
		search($neighbor_node, $routes);
		array_pop($routes);
	}
}


//$queue = new SplQueue();
//$queue->enqueue($x);
//
//$visited = array_fill(0, $n, false);
//$visited[$x] = true;
//while ($queue->isEmpty() === false) {
//	$node = $queue->dequeue();
//
//	foreach ($graphs[$node] as $neighbor_node) {
//		// 探索済み
//		if($visited[$neighbor_node] === true) {
//			continue;
//		}
//
//		// TODO ゴール
//
//		$visited[$neighbor_node] = true;
//		$queue->enqueue($neighbor_node);
//	}
//}






//while ($stdin = trim(fgets(STDIN))) {
//	[$u, $v] = explode(' ', $stdin);
//
//	$lca->addEdge($u - 1, $v - 1);
//}
//
//$lca->build();
//echo $lca->distance($x - 1, $y - 1) . PHP_EOL;
//
//
//class LowestCommonAncestor
//{
//	private int $_n;
//	private int $_logn;
//	private array $_depths;
//	private array $_distances;
//	private array $_ancestors;
//	private array $_graphs;
//
//	// コンストラクタで初期化
//	public function __construct(int $n) {
//		$this->_n = $n;
//		// 頂点の数に基づいてログ値を計算
//		$this->_logn = (int)(log($this->_n, 2) + 2);
//		// 各ノードの深さ・根からの距離・祖先情報を初期化
//		$this->_depths = array_fill(0, $this->_n, 0);
//		$this->_distances = array_fill(0, $this->_n, 0);
//		$this->_ancestors = array_fill(0, $this->_logn, array_fill(0, $this->_n, -1));
//
//		$this->_graphs = array_fill(0, $this->_n, []);
//	}
//
//	public function addEdge(int $node_x, int $node_y, int $weight = 1): void {
//		$this->_graphs[$node_x][] = [$node_y, $weight];
//		$this->_graphs[$node_y][] = [$node_x, $weight];
//	}
//
//	// 木の作成 (root_nodeをルートとした木構造を構築)
//	public function build(int $root_node = 0): void {
//		$node_stacks = [$root_node];
//		while (count($node_stacks) > 0) {
//			// 親ノード
//			$node_pre = array_pop($node_stacks);
//			foreach ($this->_graphs[$node_pre] as $graph_values) {
//				// 子ノード
//				[$node_cur, $wight] = $graph_values;
//				// 親ノードを設定し、深さと距離を更新
//				if (
//					$this->_ancestors[0][$node_cur] !== $node_pre
//					&& $this->_ancestors[0][$node_pre] !== $node_cur
//				) {
//					// 親ノードを祖先情報に追加
//					$this->_ancestors[0][$node_cur] = $node_pre;
//					// ノードcurの深さを更新 (親ノードの深さ+1)
//					// 親ノードの深さ + 1
//					$this->_depths[$node_cur] = $this->_depths[$node_pre] + 1;
//					// 親ノードの根からの距離 + 重み
//					$this->_distances[$node_cur] = $this->_distances[$node_pre] + $wight;
//
//					$node_stacks[] = $node_cur;
//				}
//			}
//		}
//
//		// ダブリングの前処理(祖先情報の更新)
//		for ($k = 1; $k < $this->_logn; $k++) {
//			for ($i = 0; $i < $this->_n; $i++) {
//				if ($this->_ancestors[$k - 1][$i] === -1) {
//					// 祖先がいない場合
//					$this->_ancestors[$k][$i] = -1;
//				} else {
//					// 祖先がいる場合
//					$this->_ancestors[$k][$i] = $this->_ancestors[$k - 1][$this->_ancestors[$k - 1][$i]];
//				}
//			}
//		}
//	}
//
//	// 最小共通祖先を求める
//	public function lca(int $node_x, int $node_y): int {
//		// 深いノードを浅いノードの深さに合わせる
//		if ($this->_depths[$node_x] > $this->_depths[$node_y]) {
//			[$node_x, $node_y] = [$node_y, $node_x];
//		}
//		// ダブリングのクエリ処理
//		for ($k = $this->_logn - 1; $k >= 0; $k--) {
//			if (((($this->_depths[$node_y] - $this->_depths[$node_x]) >> $k) & 1) === 1) {
//				$node_y = $this->_ancestors[$k][$node_y];
//			}
//		}
//
//		// すでに同じ場合、戻す
//		if ($node_x === $node_y) {
//			return $node_x;
//		}
//
//		// $node_x と $node_yがギリギリ一致しないところまでまで登る
//		// ダブリングのクエリ処理
//		for ($k = $this->_logn - 1; $k >= 0; $k--) {
//			if ($this->_ancestors[$k][$node_x] !== $this->_ancestors[$k][$node_y]) {
//				$node_x = $this->_ancestors[$k][$node_x];
//				$node_y = $this->_ancestors[$k][$node_y];
//			}
//		}
//
//		// 1つ上って戻す
//		return $this->_ancestors[0][$node_x];
//	}
//
//	// 2つの頂点の距離
//	public function distance(int $node_x, int $node_y): int {
//		return (
//			$this->_distances[$node_x] +
//			$this->_distances[$node_y] -
//			2 * $this->_distances[$this->lca($node_x, $node_y)]
//		);
//	}
//}