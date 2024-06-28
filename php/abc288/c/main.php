<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));

$abs = [];
$unique_nodes = [];
while ($stdin = trim(fgets(STDIN))) {
	$ab = explode(' ', $stdin);
	[$a, $b] = $ab;
	$unique_nodes[$a] = true;
	$unique_nodes[$b] = true;

	$abs[] = $ab;
}

$union_find = new UnionFind(count($unique_nodes));
foreach ($abs as $ab) {
	[$a, $b] = $ab;
	$union_find->unite($a - 1, $b - 1);
}

$node_root_nodes = $union_find->getNodeRootNodes();
$root_node_num = 0;
foreach ($node_root_nodes as $node => $root_node) {
	if($root_node === -1) {
		$root_node_num++;
	}
}

echo $m - (count($unique_nodes) - $root_node_num) . PHP_EOL;


class UnionFind {
	// 根の頂点数
	private array $_root_node_sizes;
	private array $_nood_root_nodes;


	public function getRootNodeSizes() {
		return $this->_root_node_sizes;
	}

	public function getNodeRootNodes() {
		return $this->_nood_root_nodes;
	}

	public function __construct(int $n) {
		$this->_root_node_sizes = array_fill(0, $n, 1);
		$this->_nood_root_nodes = array_fill(0, $n, -1);
	}

	/*
	 * 根を探す
	 * (経路圧縮も同時に実行)
	 * @param int $node
	 * @return int
	 */
	public function find(int $node): int {
		// 根の場合、自身を戻す
		if ($this->_nood_root_nodes[$node] == -1) {
			return $node;
		} else { // 根でない場合
			$nodes = [];
			// 親ノードを順繰り根に向かって進む
			while ($this->_nood_root_nodes[$node] >= 0) {
				$nodes[] = $node;
				$node = $this->_nood_root_nodes[$node];
			}
			// 順繰り進んだすべてのノードの根を変更
			foreach ($nodes as $node_value) {
				$this->_nood_root_nodes[$node_value] = $node;
			}
			return $node;
		}
	}

	/**
	 * 2つの頂点を連結する
	 * @param int $node_x
	 * @param int $node_y
	 * @return bool 連結出来たかどうか
	 */
	public function unite(int $node_x, int $node_y): bool {
		// 代表値 (木の根) を求める
		$root_x = $this->find($node_x);
		$root_y = $this->find($node_y);

		// すでに同じ集合に属するときは何もしない
		if ($root_x === $root_y) {
			return false;
		}

		// 根の頂点数が多きいものに小さいものを連結
		if ($this->_root_node_sizes[$root_x] < $this->_root_node_sizes[$root_y]) {
			[$root_x, $root_y] = [$root_y, $root_x];
		}
		$this->_nood_root_nodes[$root_y] = $root_x;
		$this->_root_node_sizes[$root_x] += $this->_root_node_sizes[$root_y];

		return true;
	}

	/**
	 * 2つの頂点が連結しているかどうか
	 * @param int $node_x
	 * @param int $node_y
	 * @return bool
	 */
	public function getIsUnited(int $node_x, int $node_y): bool {
		$node_x = $this->find($node_x);
		$node_y = $this->find($node_y);
		return $node_x == $node_y;
	}

	/**
	 * 頂点が連結している根の頂点酢
	 * @param int $node_x
	 * @return int
	 */
	public function getRootNodeSize(int $node_x): int {
		return $this->_root_node_sizes[$this->find($node_x)];
	}
}

