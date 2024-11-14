<?php

// 入力の読み込み
fscanf(STDIN, "%d %d", $n, $M);

$A = [];
$B = [];
$C = [];

// 辺の情報を読み込む
for ($i = 1; $i <= $M; $i++) {
	fscanf(STDIN, "%d %d %d", $A[$i], $B[$i], $C[$i]);
}

// 辺を長さの小さい順にソートする
$graphs = [];
for ($i = 1; $i <= $M; $i++) {
	$graphs[] = [$A[$i], $B[$i], $C[$i]];
}
usort($graphs, function($x, $y) {
	// 昇順ソート($cost)
	return $x[2] - $y[2];
});

$ans = 0;
$union_find = new UnionFind($n);
for ($i = 0; $i < count($graphs); $i++) {
	[$x, $y, $cost] = $graphs[$i];
	// ことなるグループの場合、辺を追加する
	if ($union_find->same($x, $y) === false) {
		$union_find->unite($x, $y);
		$ans += $cost;
	}
}
echo $ans . PHP_EOL;

// Union-Find クラスの実装
class UnionFind {
	private $parent = [];
	private $rank = [];

	public function __construct($n) {
		$this->init($n);
	}

	public function init($n) {
		for ($i = 1; $i <= $n; $i++) {
			$this->parent[$i] = $i;
			$this->rank[$i] = 0;
		}
	}

	public function find($x) {
		if ($this->parent[$x] != $x) {
			$this->parent[$x] = $this->find($this->parent[$x]);
		}
		return $this->parent[$x];
	}

	public function unite($x, $y) {
		$xRoot = $this->find($x);
		$yRoot = $this->find($y);
		if ($xRoot == $yRoot) {
			return;
		}
		if ($this->rank[$xRoot] < $this->rank[$yRoot]) {
			$this->parent[$xRoot] = $yRoot;
		} else {
			$this->parent[$yRoot] = $xRoot;
			if ($this->rank[$xRoot] == $this->rank[$yRoot]) {
				$this->rank[$xRoot]++;
			}
		}
	}

	public function same($x, $y) {
		return $this->find($x) == $this->find($y);
	}
}
