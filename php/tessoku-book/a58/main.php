<?php

[$n, $q] = fscanf(STDIN, "%d %d");

$segment_tree = new SegmentTree($n);
while ($stdin = trim(fgets(STDIN))) {
	$queries = array_map('intval', explode(' ', $stdin));

	if ($queries[0] === 1) {
		$pos = $queries[1];
		$x = $queries[2];
		$segment_tree->update($pos, $x);
	} elseif ($queries[0] === 2) {
		$l = $queries[1];
		$r = $queries[2];
		$ans = $segment_tree->query($l, $r, 1, $segment_tree->getSize() + 1, 1);
		echo $ans . PHP_EOL;
	}
}

class SegmentTree {
	private int $_size;
	private array $_trees;

	public function getSize(): int {
		return $this->_size;
	}

	public function __construct(int $n) {
		$this->_size = 1;
		while ($this->_size < $n) {
			$this->_size *= 2;
		}
		$this->_trees = array_fill(0, $this->_size * 2, 0);
	}

	public function update(int $pos, int $x) {
		$pos += $this->_size - 1;
		$this->_trees[$pos] = $x;
		while($pos > 1) {
			$pos = intdiv($pos, 2);
			$this->_trees[$pos] = max($this->_trees[$pos * 2], $this->_trees[$pos * 2 + 1]);
		}
	}

	public function query(int $l, int $r, int $a, int $b, int $u) {
		if($r <= $a || $b <= $l) {
			return PHP_INT_MIN;
		}
		if($l <= $a && $b <= $r) {
			return $this->_trees[$u];
		}
		$m = intdiv($a + $b, 2);
		$vl = $this->query($l, $r, $a, $m, $u * 2);
		$vr = $this->query($l, $r, $m, $b, $u * 2 + 1);
		return max($vl, $vr);
	}
}
