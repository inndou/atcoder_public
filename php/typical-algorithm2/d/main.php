<?php

class LowestCommonAncestor
{
	private int $_n;
	private int $_logn;
	private array $_depths;
	private array $_distances;
	private array $_ancestors;
	private array $_graphs;

	// コンストラクタで初期化
	public function __construct(int $n) {
		$this->_n = $n;
		// 頂点の数に基づいてログ値を計算
		$this->_logn = (int)(log($this->_n, 2) + 2);
		// 各ノードの深さ・根からの距離・祖先情報を初期化
		$this->_depths = array_fill(0, $this->_n, 0);
		$this->_distances = array_fill(0, $this->_n, 0);
		$this->_ancestors = array_fill(0, $this->_logn, array_fill(0, $this->_n, -1));

		$this->_graphs = array_fill(0, $this->_n, []);
	}

	public function addEdge(int $node_x, int $node_y, int $weight = 1): void {
		$this->_graphs[$node_x][] = [$node_y, $weight];
		$this->_graphs[$node_y][] = [$node_x, $weight];
	}

	// 木の作成 (root_nodeをルートとした木構造を構築)
	public function build(int $root_node = 0): void {
		$node_stacks = [$root_node];
		while (count($node_stacks) > 0) {
			// 親ノード
			$node_pre = array_pop($node_stacks);
			foreach ($this->_graphs[$node_pre] as $graph_values) {
				// 子ノード
				[$node_cur, $wight] = $graph_values;
				// 親ノードを設定し、深さと距離を更新
				if (
					$this->_ancestors[0][$node_cur] !== $node_pre
					&& $this->_ancestors[0][$node_pre] !== $node_cur
				) {
					// 親ノードを祖先情報に追加
					$this->_ancestors[0][$node_cur] = $node_pre;
					// ノードcurの深さを更新 (親ノードの深さ+1)
					// 親ノードの深さ + 1
					$this->_depths[$node_cur] = $this->_depths[$node_pre] + 1;
					// 親ノードの根からの距離 + 重み
					$this->_distances[$node_cur] = $this->_distances[$node_pre] + $wight;

					$node_stacks[] = $node_cur;
				}
			}
		}

		// タブリング(祖先情報の更新)
		for ($k = 1; $k < $this->_logn; $k++) {
			for ($i = 0; $i < $this->_n; $i++) {
				if ($this->_ancestors[$k - 1][$i] === -1) {
					// 祖先がいない場合
					$this->_ancestors[$k][$i] = -1;
				} else {
					// 祖先がいる場合
					$this->_ancestors[$k][$i] = $this->_ancestors[$k - 1][$this->_ancestors[$k - 1][$i]];
				}
			}
		}
	}

	// 最小共通祖先を求める
	public function lca(int $node_x, int $node_y): int {
		// 深いノードを浅井ノードの深さに合わせる
		if ($this->_depths[$node_x] > $this->_depths[$node_y]) {
			[$node_x, $node_y] = [$node_y, $node_x];
		}
		for ($k = $this->_logn - 1; $k >= 0; $k--) {
			if ((($this->_depths[$node_y] - $this->_depths[$node_x]) >> $k) & 1) {
				$node_y = $this->_ancestors[$k][$node_y];
			}
		}

		// すでに同じ場合、戻す
		if ($node_x === $node_y) {
			return $node_x;
		}

		// $node_x と $node_yがギリギリ一致しないところまでまで登る
		for ($k = $this->_logn - 1; $k >= 0; $k--) {
			if ($this->_ancestors[$k][$node_x] !== $this->_ancestors[$k][$node_y]) {
				$node_x = $this->_ancestors[$k][$node_x];
				$node_y = $this->_ancestors[$k][$node_y];
			}
		}

		// 1つ上って戻す
		return $this->_ancestors[0][$node_x];
	}

	// 2つの頂点の距離
	public function distance(int $node_x, int $node_y): int {
		return (
			$this->_distances[$node_x] +
			$this->_distances[$node_y] -
			2 * $this->_distances[$this->lca($node_x, $node_y)]
		);
	}
}


// 問題を解く
fscanf(STDIN, "%d", $N);
$tree = new LowestCommonAncestor($N);
for ($i = 0; $i < $N - 1; $i++) {
	fscanf(STDIN, "%d %d", $a, $b);
	$tree->addEdge($a - 1, $b - 1);
}
$tree->build();

fscanf(STDIN, "%d", $Q);
for ($i = 0; $i < $Q; $i++) {
	fscanf(STDIN, "%d %d", $u, $v);
	echo ($tree->query($u - 1, $v - 1) + 1) . "\n";
}



