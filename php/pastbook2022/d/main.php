<?php

class LowestCommonAncestor
{
	private int $_n;
	private int $_log_n;
    private array $_graphs;
    private array $_dists;
    // ノードの深さ
	private array $_depths;
    // 祖先情報(ダブリングの$dps)
	private array $_ancestors;

	// コンストラクタで初期化
	public function __construct(int $n) {
		$this->_n = $n;
		$this->_log_n = intval(log($this->_n, 2) + 1); // + 1は安全マージン
        $this->_graphs = array_fill(0, $this->_n, []);
        $this->_dists = array_fill(0, $this->_n, 0);
		$this->_depths = array_fill(0, $this->_n, 0);
		$this->_ancestors = array_fill(0, $this->_log_n, array_fill(0, $this->_n, -1));
	}

	public function addEdge(int $node_x, int $node_y, int $weight = 1): void {
		$this->_graphs[$node_x][$node_y] = $weight;
        $this->_graphs[$node_y][$node_x] = $weight;
	}

    /**
     * ダブリングの前処理
     * @param int $root_node
     * @return void
     */
	public function build(int $root_node = 0): void {
        // ダブリングの$dps[0]の作成
		$node_stacks = [$root_node];
		while (count($node_stacks) > 0) {
			$parent_node = array_pop($node_stacks);
			foreach ($this->_graphs[$parent_node] as $child_node => $wight) {
				// $_dists・$_depthsの更新
				if (
					$this->_ancestors[0][$child_node] !== $parent_node
					&& $this->_ancestors[0][$parent_node] !== $child_node
				) {
					$this->_ancestors[0][$child_node] = $parent_node;
					// 親ノードの深さ + 1
					$this->_depths[$child_node] = $this->_depths[$parent_node] + 1;
					// 親ノードの根からの距離 + 重み
					$this->_dists[$child_node] = $this->_dists[$parent_node] + $wight;
					$node_stacks[] = $child_node;
				}
			}
		}

		// タブリングの前処理
		for ($i = 1; $i < $this->_log_n; $i++) {
			for ($j = 0; $j < $this->_n; $j++) {
				if ($this->_ancestors[$i - 1][$j] === -1) {
					// 祖先がいない場合
					$this->_ancestors[$i][$j] = -1;
				} else {
					// 祖先がいる場合
					$this->_ancestors[$i][$j] = $this->_ancestors[$i - 1][$this->_ancestors[$i - 1][$j]];
				}
			}
		}
	}

    /**
     * 最小共通祖先を求める
     * @param int $node_x
     * @param int $node_y
     * @return int
     */
	public function query(int $node_x, int $node_y): int {
		// 深いノードを浅いノードの深さに合わせる
		if ($this->_depths[$node_x] > $this->_depths[$node_y]) {
			[$node_x, $node_y] = [$node_y, $node_x];
		}

        // ダブリングのクエリ処理
        // 深い方が浅い方の深さまで登る
		for ($k = $this->_log_n - 1; $k >= 0; $k--) {
			if ((($this->_depths[$node_y] - $this->_depths[$node_x]) >> $k) & 1) {
				$node_y = $this->_ancestors[$k][$node_y];
			}
		}

		// すでに同じ場合、戻す
		if ($node_x === $node_y) {
			return $node_x;
		}

        // ダブリングのクエリ処理
		// $node_x と $node_yがギリギリ一致しないところまでまで登る
		for ($k = $this->_log_n - 1; $k >= 0; $k--) {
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
			$this->_dists[$node_x] +
			$this->_dists[$node_y] -
			2 * $this->_dists[$this->query($node_x, $node_y)]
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

