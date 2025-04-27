<?php

[$n, $q] = fscanf(STDIN, "%d %d");

$segment_tree = new SegmentTree($n, fn($a, $b) => max($a, $b),
    0);
for($key = 0; $key < $q; $key++) {
    $queries = explode(' ', trim(fgets(STDIN)));
    if($queries[0] === '1') {
        $pos = $queries[1]  - 1;
        $x = $queries[2];
        $segment_tree->update($pos, $x);

    } else {
        $l = $queries[1] - 1;
        $r = $queries[2] - 1;
        $ans = $segment_tree->query($l, $r);
        echo $ans . PHP_EOL;
    }
}



class SegmentTree
{
    private int $_leef_size;
    private array $_trees;
    /**
     * @var callable
     */
    private $_operation;
    private int $_initail_value;

    /**
     * @param int $n
     * @param callable $operation
     * @param int $initilal_value
     */
    public function __construct(int $n, callable $operation, int $initilal_value)
    {
        $this->_operation  = $operation;
        $this->_initail_value = $initilal_value;

        $this->_leef_size = 1;
        while ($this->_leef_size < $n) {
            $this->_leef_size <<= 1;
        }

        // 完全二分木(1-indexed)
        $this->_trees = array_fill(1, 2 * $this->_leef_size, $initilal_value);
    }

    /**
     * @param array $array
     * @param callable $operation
     * @param int $initial_value
     * @return self
     */
    public static function fromArray(array $array, callable $operation, int $initial_value): self
    {
        $segment_tree = new self(count($array), $operation, $initial_value);
        // leaf
        foreach ($array as $key => $value) {
            $segment_tree->_trees[$segment_tree->_leef_size + $key] = $value;
        }

        // leaf以外
        for ($i = $segment_tree->_leef_size - 1; $i >= 1; --$i) {
            $segment_tree->_trees[$i] = $operation(
                $segment_tree->_trees[2 * $i],
                $segment_tree->_trees[2 * $i + 1]
            );
        }
        return $segment_tree;
    }

    /**
     * @param int $leaf_pos
     * @param int $value
     * @return void
     */
    public function update(int $leaf_pos, int $value): void
    {
        // 初期値
        $child_pos = $leaf_pos + $this->_leef_size;
        $this->_trees[$child_pos] = $value;

        $parent_pos = $child_pos;
        while ($parent_pos > 1) {
            // 完全二分木類似(1-indexed)
            $parent_pos = (int)floor($child_pos / 2);

            // 子の値を反映して上昇
            $left_val = $this->_trees[$parent_pos * 2] ?? 0;
            $right_val = $this->_trees[$parent_pos * 2 + 1] ?? 0;
            $this->_trees[$parent_pos] = ($this->_operation)($left_val, $right_val);

            $child_pos = $parent_pos;
        }
    }

    /**
     * [l, r)
     * @param int $leaf_left_pos
     * @param int $leaf_right_pos
     * @return int
     */
    public function query(int $leaf_left_pos, int $leaf_right_pos): int {
        return $this->queryRecursive($leaf_left_pos, $leaf_right_pos, 1, 0, $this->_leef_size);
    }

    /**
     * @param int $leaf_left_pos
     * @param int $leaf_right_pos
     * @param int $segment_root_pos
     * @param int $segment_left_pos
     * @param int $segment_right_pos
     * @return int
     */
    private function queryRecursive(int $leaf_left_pos, int $leaf_right_pos, int $segment_root_pos, int $segment_left_pos, int $segment_right_pos): int
    {
        // 全部範囲外
        if ($leaf_right_pos <= $segment_left_pos || $segment_right_pos <= $leaf_left_pos) {
            return $this->_initail_value;
        }

        // 全部含む
        if ($leaf_left_pos <= $segment_left_pos && $segment_right_pos <= $leaf_right_pos) {
            return $this->_trees[$segment_root_pos];
        }

        // 再帰処理
        $segment_middle_pos = intdiv($segment_left_pos + $segment_right_pos, 2);
        $left_value  = $this->queryRecursive($leaf_left_pos, $leaf_right_pos, 2 * $segment_root_pos,     $segment_left_pos,   $segment_middle_pos);
        $right_value = $this->queryRecursive($leaf_left_pos, $leaf_right_pos, 2 * $segment_root_pos + 1, $segment_middle_pos,   $segment_right_pos);
        return ($this->_operation)($left_value, $right_value);
    }
}

// 最大値
$data = [3, 1, 4, 1, 5, 9];
$segMax = SegmentTree::fromArray(
    $data,
    fn($a, $b) => max($a, $b),
    PHP_INT_MIN
);
echo $segMax->query(1, 5);

// 区間和
$segSum = new SegmentTree(count($data), fn($a, $b) => $a + $b, 0);
foreach ($data as $key => $value) {
    $segSum->update($key, $value);
}
echo $segSum->query(2, 6);






//class SegmentTree
//{
//    private int $_leaf_size;
//    private array $_trees;
//
//    /**
//     * @return int
//     */
//    public function getLeafSize(): int
//    {
//        return $this->_leaf_size;
//    }
//
//
//    /**
//     * @param int $n
//     */
//    public function __construct(int $n)
//    {
//        $this->_leaf_size = 1;
//        while ($this->_leaf_size < $n) {
//            $this->_leaf_size *= 2;
//        }
//
//        // 完全二分木(1-indexed)
//        $tree_size = $this->_leaf_size * 2;
//        $this->_trees = array_fill(0, $tree_size + 1, 0);
//    }
//
//    /**
//     * @param int $leaf_pos
//     * @param int $leaf_value
//     */
//    public function update(int $leaf_pos, int $leaf_value): void
//    {
//        // 初期値
//        $child_pos = $leaf_pos + $this->_leaf_size - 1;
//        $this->_trees[$child_pos] = $leaf_value;
//
//        $parent_pos = $child_pos;
//        while ($parent_pos > 1) {
//            // 完全二分木類似(1-indexed)
//            $parent_pos = (int)floor($child_pos / 2);
//
//            // 子の値を反映して上昇
//            $left_val = $this->_trees[$parent_pos * 2] ?? 0;
//            $right_val = $this->_trees[$parent_pos * 2 + 1] ?? 0;
//            $this->_trees[$parent_pos] = max($left_val, $right_val);
//
//            $child_pos = $parent_pos;
//        }
//    }
//
//    /**
//     * 区間クエリの実行
//     * @param int $leaf_left_pos
//     * @param int $leaf_right_pos
//     * @param int $segment_left_pos
//     * @param int $segment_right_pos
//     * @param int $segment_root_pos
//     * @return int
//     */
//    public function query(
//        int $leaf_left_pos,
//        int $leaf_right_pos,
//        int $segment_left_pos,
//        int $segment_right_pos,
//        int $segment_root_pos
//    ): int
//    {
//        // 範囲外
//        if ($leaf_right_pos <= $segment_left_pos || $segment_right_pos <= $leaf_left_pos) {
//            return PHP_INT_MIN;
//        }
//
//        // 全部含む
//        if ($leaf_left_pos <= $segment_left_pos && $segment_right_pos <= $leaf_right_pos) {
//            return $this->_trees[$segment_root_pos];
//        }
//
//        // 再帰処理
//        $segment_middle_pos = (int)floor(($segment_left_pos + $segment_right_pos) / 2);
//        $left = $this->query($leaf_left_pos, $leaf_right_pos, $segment_left_pos, $segment_middle_pos, $segment_root_pos * 2);
//        $right = $this->query($leaf_left_pos, $leaf_right_pos, $segment_middle_pos, $segment_right_pos, $segment_root_pos * 2 + 1);
//
//        return max($left, $right);
//    }
//}
//
//
////class SegmentTree{
////    private int $_size;
////    private array $_trees;
////
////    public function getSize(): int {
////        return $this->_size;
////    }
////
////    public function __construct(int $n)
////    {
////        $this->_size = 1;
////        while ($this->_size < $n) {
////            $this->_size *= 2;
////        }
////        $this->_trees = array_fill(1, $this->_size * 2 - 1, 0);
////    }
////
////
////    public function update($pos, $x) {
////        $pos = $pos + $this->_size - 1;
////        $this->_trees[$pos] = $x;
////        while ($pos > 1) {
////            $pos = intdiv($pos, 2);
////            $this->_trees[$pos] = max($this->_trees[$pos * 2], $this->_trees[$pos * 2 + 1]);
////        }
////    }
////
////    public function fold($left, $right, $start, $end, $key) {
////        // 範囲外
////        if($right <= $start || $end <= $left) {
////            return PHP_INT_MIN;
////        }
////
////        // 全部含む
////        if($left <= $start && $end <= $right) {
////            return $this->_trees[$key];
////        }
////
////        $middle = intdiv($start + $end, 2);
////        $left_value = $this->fold($left, $right, $start, $middle, $key * 2);
////        $right_value = $this->fold($left, $right, $middle, $end, $key * 2 + 1);
////        return max($left_value, $right_value);
////    }
////}
//
//
////$segment_tree = new SegmentTree($n);
////while ($stdin = trim(fgets(STDIN))) {
////	$queries = array_map('intval', explode(' ', $stdin));
////
////	if ($queries[0] === 1) {
////		$pos = $queries[1];
////		$x = $queries[2];
////		$segment_tree->update($pos, $x);
////	} elseif ($queries[0] === 2) {
////		$l = $queries[1];
////		$r = $queries[2];
////		$ans = $segment_tree->fold($l, $r, 1, $segment_tree->getSize() + 1, 1);
////		echo $ans . PHP_EOL;
////	}
////}
////
////class SegmentTree {
////	private int $_size;
////	private array $_trees;
////
////	public function getSize(): int {
////		return $this->_size;
////	}
////
////	/**
////	 * @param int $n
////	 */
////	public function __construct(int $n) {
////		// 構造上、pow(2, n) であることが望ましい
////		$this->_size = 1;
////		while ($this->_size < $n) {
////			$this->_size *= 2;
////		}
////		$this->_trees = array_fill(0, $this->_size * 2, 0);
////	}
////
////	/**
////	 * @param int $pos 土台の外部的な位置
////	 * @param int $x  土台の外部的な位置の値
////	 * @return void
////	 */
////	public function update(int $pos, int $x) {
////		// $pos = $pos + $this->_size - 1; と土台が内部的な位置が振り分けられる
////		$pos += $this->_size - 1;
////		$this->_trees[$pos] = $x;
////		while($pos > 1) {
////			// 一つ上の親の位置
////			$pos = intdiv($pos, 2);
////			// 一つ上の親の位置の値を更新
////			$this->_trees[$pos] = max($this->_trees[$pos * 2], $this->_trees[$pos * 2 + 1]);
////		}
////	}
////
////	/**
////	 * @param int $left 入力する土台の外部的な左要素
////	 * @param int $light 入力する土台の外部的な左要素
////	 * @param int $start 土台の外部的な最小値
////	 * @param int $last 土台の外部的な最大値
////	 * @param int $key 一番上の親の位置(現在処理中の位置)
////	 * @return int
////	 */
////	public function fold(int $left, int $light, int $start, int $last, int $key): int {
////		// 範囲外
////		if($light <= $start || $last <= $left) {
////			return PHP_INT_MIN;
////		}
////		// 全部含む
////		if($left <= $start && $last <= $light) {
////			return $this->_trees[$key];
////		}
////		$middle = intdiv($start + $last, 2);
////		$vl = $this->fold($left, $light, $start, $middle, $key * 2);
////		$vr = $this->fold($left, $light, $middle, $last, $key * 2 + 1);
////		return max($vl, $vr);
////	}
////}
