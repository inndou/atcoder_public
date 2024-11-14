<?php

// 入力の読み込み
fscanf(STDIN, "%d %d", $N, $M);

$A = [];
$B = [];
$C = [];

// 辺の情報を読み込む
for ($i = 1; $i <= $M; $i++) {
	fscanf(STDIN, "%d %d %d", $A[$i], $B[$i], $C[$i]);
}

// 辺を長さの小さい順にソートする
$EdgeList = [];
for ($i = 1; $i <= $M; $i++) {
	$EdgeList[] = ['cost' => $C[$i], 'index' => $i];
}
usort($EdgeList, function($a, $b) {
	return $a['cost'] - $b['cost'];
});

// 最小全域木を求める
$Answer = 0;
$UF = new UnionFind($N);
for ($i = 0; $i < count($EdgeList); $i++) {
	$idx = $EdgeList[$i]['index'];
	if (!$UF->same($A[$idx], $B[$idx])) {
		$UF->unite($A[$idx], $B[$idx]);
		$Answer += $C[$idx];
	}
}
echo $Answer . PHP_EOL;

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
