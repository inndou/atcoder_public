<?php

class LowestCommonAncestor
{
	// クラス内のメンバ変数を宣言
	private int $_n;          // ノード数
	private int $_logn;       // 木の深さに基づくログ値
	private array $_depths;   // 各ノードの深さ
	private array $_distances; // 各ノードの根からの距離
	private array $_ancestors; // 各ノードの祖先情報
	private array $_edges;     // 各ノード間のエッジ情報

	// コンストラクタで初期化
	public function __construct(int $n) {
		// ノード数をセット
		$this->_n = $n;
		// ノード数に基づいて、ログ値を計算 (二進数でのビットシフトを考慮)
		$this->_logn = (int)(log($this->_n, 2) + 2);
		// ノードの深さを初期化 (すべて0)
		$this->_depths = array_fill(0, $this->_n, 0);
		// 各ノードの根からの距離を初期化 (すべて0)
		$this->_distances = array_fill(0, $this->_n, 0);
		// 各ノードの祖先情報を初期化 (-1は祖先がいないことを意味)
		$this->_ancestors = array_fill(0, $this->_logn, array_fill(0, $this->_n, -1));
		// 各ノード間のエッジ情報を初期化 (空の配列)
		$this->_edges = array_fill(0, $this->_n, []);
	}

	// 2つの頂点を結ぶ重み付き辺を追加
	public function addEdge(int $node_x, int $node_y, int $weight = 1): void {
		// ノードxからノードyへのエッジを追加 (双方向)
		$this->_edges[$node_x][] = [$node_y, $weight];
		// ノードyからノードxへのエッジも追加 (双方向)
		$this->_edges[$node_y][] = [$node_x, $weight];
	}

	// 木の作成 (root_nodeをルートとした木構造を構築)
	public function build(int $root_node = 0): void {
		// 深さ優先探索のためのスタックを初期化 (ルートノードから開始)
		$node_stacks = [$root_node];
		// スタックが空になるまでループ
		while (count($node_stacks) > 0) {
			// 現在のノードをスタックから取り出す
			$node_pre = array_pop($node_stacks);
			// 現在のノードに隣接する各ノードに対してループ
			foreach ($this->_edges[$node_pre] as $edge) {
				[$node_cur, $wight] = $edge;
				// 親ノードを設定し、深さと距離を更新
				if (
					$this->_ancestors[0][$node_cur] !== $node_pre
					&& $this->_ancestors[0][$node_pre] !== $node_cur
				) {
					// ノードcurの親ノードをnode_preに設定
					$this->_ancestors[0][$node_cur] = $node_pre;
					// ノードcurの深さを更新 (親ノードの深さ+1)
					$this->_depths[$node_cur] = $this->_depths[$node_pre] + 1;
					// ノードcurの根からの距離を更新 (親ノードの距離+エッジの重み)
					$this->_distances[$node_cur] = $this->_distances[$node_pre] + $wight;
					// ノードcurをスタックに追加 (次の処理対象)
					$node_stacks[] = $node_cur;
				}
			}
		}

		// 各ノードの祖先情報を更新 (ダブリングテクニック)
		for ($k = 1; $k < $this->_logn; $k++) {
			for ($i = 0; $i < $this->_n; $i++) {
				if ($this->_ancestors[$k - 1][$i] === -1) {
					// 祖先がいない場合は-1を維持
					$this->_ancestors[$k][$i] = -1;
				} else {
					// 祖先がいる場合は2^kステップ前の祖先を設定
					$this->_ancestors[$k][$i] = $this->_ancestors[$k - 1][$this->_ancestors[$k - 1][$i]];
				}
			}
		}
	}

	// u と v (0-indexed) の最小共通祖先 (LCA) を求める
	public function lca(int $u, int $v): int {
		// uよりもvのほうが深い状態にしておく (uが浅い方)
		if ($this->_depths[$u] > $this->_depths[$v]) {
			list($u, $v) = [$v, $u];
		}

		// vの深さをuに合わせる (vを上に移動)
		for ($k = $this->_logn - 1; $k >= 0; $k--) {
			if ((($this->_depths[$v] - $this->_depths[$u]) >> $k) & 1) {
				$v = $this->_ancestors[$k][$v];
			}
		}

		// 同じノードになったら、それがLCA
		if ($u === $v) {
			return $u;
		}

		// uとvがギリギリ一致しないように親方向に登る
		for ($k = $this->_logn - 1; $k >= 0; $k--) {
			if ($this->_ancestors[$k][$u] !== $this->_ancestors[$k][$v]) {
				$u = $this->_ancestors[$k][$u];
				$v = $this->_ancestors[$k][$v];
			}
		}

		// 最後に1ステップ親方向に登ったところがLCAになる
		return $this->_ancestors[0][$u];
	}

	// u と v (0-indexed) の距離を求める (便利な関数)
	public function distance(int $u, int $v): int {
		// uとvの根からの距離の合計から、共通祖先までの2倍の距離を引く
		return (
			$this->_distances[$u] +
			$this->_distances[$v] -
			2 * $this->_distances[$this->lca($u, $v)]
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
	echo ($tree->lca($u - 1, $v - 1) + 1) . "\n";
}



