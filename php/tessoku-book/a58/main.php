<?php

[$n, $q] = fscanf(STDIN, "%d %d");

$segment_tree = new SegmentTree($n);
for($i = 0; $i < $q; $i++) {
    $queries = explode(' ', trim(fgets(STDIN)));
    if($queries[0] === '1') {
        $pos = $queries[1];
        $x = $queries[2];
        $segment_tree->update($pos, $x);

    } else {
        $l = $queries[1];
        $r = $queries[2];
        $ans = $segment_tree->fold($l, $r, 1, $segment_tree->getSize() + 1, 1);
        echo $ans . PHP_EOL;
    }
}


class SegmentTree{
    private int $_size;
    private array $_trees;

    public function getSize(): int {
        return $this->_size;
    }

    public function __construct(int $n)
    {
        $this->_size = 1;
        while ($this->_size < $n) {
            $this->_size *= 2;
        }
        $this->_trees = array_fill(1, $this->_size * 2 - 1, 0);
    }


    public function update($pos, $x) {
        $pos = $pos + $this->_size - 1;
        $this->_trees[$pos] = $x;
        while ($pos > 1) {
            $pos = intdiv($pos, 2);
            $this->_trees[$pos] = max($this->_trees[$pos * 2], $this->_trees[$pos * 2 + 1]);
        }
    }

    public function fold($left, $right, $start, $end, $key) {
        // 範囲外
        if($right <= $start || $end <= $left) {
            return PHP_INT_MIN;
        }

        // 全部含む
        if($left <= $start && $end <= $right) {
            return $this->_trees[$key];
        }

        $middle = intdiv($start + $end, 2);
        $left_value = $this->fold($left, $right, $start, $middle, $key * 2);
        $right_value = $this->fold($left, $right, $middle, $end, $key * 2 + 1);
        return max($left_value, $right_value);
    }
}


//$segment_tree = new SegmentTree($n);
//while ($stdin = trim(fgets(STDIN))) {
//	$queries = array_map('intval', explode(' ', $stdin));
//
//	if ($queries[0] === 1) {
//		$pos = $queries[1];
//		$x = $queries[2];
//		$segment_tree->update($pos, $x);
//	} elseif ($queries[0] === 2) {
//		$l = $queries[1];
//		$r = $queries[2];
//		$ans = $segment_tree->fold($l, $r, 1, $segment_tree->getSize() + 1, 1);
//		echo $ans . PHP_EOL;
//	}
//}
//
//class SegmentTree {
//	private int $_size;
//	private array $_trees;
//
//	public function getSize(): int {
//		return $this->_size;
//	}
//
//	/**
//	 * @param int $n
//	 */
//	public function __construct(int $n) {
//		// 構造上、pow(2, n) であることが望ましい
//		$this->_size = 1;
//		while ($this->_size < $n) {
//			$this->_size *= 2;
//		}
//		$this->_trees = array_fill(0, $this->_size * 2, 0);
//	}
//
//	/**
//	 * @param int $pos 土台の外部的な位置
//	 * @param int $x  土台の外部的な位置の値
//	 * @return void
//	 */
//	public function update(int $pos, int $x) {
//		// $pos = $pos + $this->_size - 1; と土台が内部的な位置が振り分けられる
//		$pos += $this->_size - 1;
//		$this->_trees[$pos] = $x;
//		while($pos > 1) {
//			// 一つ上の親の位置
//			$pos = intdiv($pos, 2);
//			// 一つ上の親の位置の値を更新
//			$this->_trees[$pos] = max($this->_trees[$pos * 2], $this->_trees[$pos * 2 + 1]);
//		}
//	}
//
//	/**
//	 * @param int $left 入力する土台の外部的な左要素
//	 * @param int $light 入力する土台の外部的な左要素
//	 * @param int $start 土台の外部的な最小値
//	 * @param int $last 土台の外部的な最大値
//	 * @param int $key 一番上の親の位置(現在処理中の位置)
//	 * @return int
//	 */
//	public function fold(int $left, int $light, int $start, int $last, int $key): int {
//		// 範囲外
//		if($light <= $start || $last <= $left) {
//			return PHP_INT_MIN;
//		}
//		// 全部含む
//		if($left <= $start && $last <= $light) {
//			return $this->_trees[$key];
//		}
//		$middle = intdiv($start + $last, 2);
//		$vl = $this->fold($left, $light, $start, $middle, $key * 2);
//		$vr = $this->fold($left, $light, $middle, $last, $key * 2 + 1);
//		return max($vl, $vr);
//	}
//}
