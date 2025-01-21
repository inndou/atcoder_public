<?php

[$n, $m] = fscanf(STDIN, "%d %d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));


$union_find = new UnionFind($n);

$uvws = [];
$uvs = [];
while ($stdin = trim(fgets(STDIN))) {
	[$u, $v, $w] = array_map('intval', explode(' ', $stdin));
	$union_find->unite($u - 1, $v - 1);
	$uvws[$u - 1][$v - 1] = $w;
}

$node_root_nodes = $union_find->getNodeRootNodes();
$root_nodes = array_unique($node_root_nodes);

$anss = [];
foreach ($root_nodes as $root_node) {
	if($root_node === -1) {
		continue;
	}

	$start_node = $root_node;

	$anss[$start_node] = 0;
	countHouse($start_node, 0);
}

function hoge($node_pre, $weight_pre) {
	global $uvws, $anss;
	// 再帰完了条件
	if(isset($uvws[$node_pre]) === false) {
		return;
	}

	foreach ($uvws[$node_pre] as $v => $w) {
		$anss[$v] = $weight_pre + $w;
		countHouse($v, $weight_pre + $w);
	}
}

ksort($anss, SORT_NUMERIC);

for($i = 0; $i < $n; $i++) {

}

echo implode(' ', $anss) . PHP_EOL;











class UnionFind {
	// 根の頂点数
	private array $_root_node_sizes;
	private array $_nood_root_nodes;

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
	 * 頂点が連結している根の頂点数
	 * @param int $node_x
	 * @return int
	 */
	public function getRootNodeSize(int $node_x): int {
		return $this->_root_node_sizes[$this->find($node_x)];
	}

	public function getNodeRootNodes(): array {
		return $this->_nood_root_nodes;
	}
}