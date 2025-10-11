<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
[$q] = fscanf(STDIN, "%d");
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$segment_tree = new LazyPropagationSegmentTree($n);
for($i = 0; $i < $n; $i++) {
    $segment_tree->update($i, $as[$i]);
}

for($i = 0; $i < $q; $i++) {
    $queries = array_map('intval', explode(' ', trim(fgets(STDIN))));

    if($queries[0] === 1) {
        $l = $queries[1];
        $r = $queries[2];
        $x = $queries[3];
        $segment_tree->rangeUpdate($l, $r, $x, 1, 0, $segment_tree->getLeafSize());
    } else {
        $l = $queries[1];
        $r = $queries[2];
        $ans = $segment_tree->query($l, $r, 1, 0, $segment_tree->getLeafSize());
        echo $ans . PHP_EOL;
    }
}



class LazyPropagationSegmentTree
{
    private int $_tree_size;
    private int $_leaf_size;
    private array $_trees;
    private array $_lazy_values;

    /**
     * @return int
     */
    public function getLeafSize(): int {
        return $this->_leaf_size;
    }

    /**
     * @param int $n
     */
    public function __construct(int $n) {
        $this->_leaf_size = 1;
        while ($this->_leaf_size < $n) {
            $this->_leaf_size *= 2;
        }

        // 完全二分木(1-indexed)
        $this->_tree_size = $this->_leaf_size * 2 - 1;
        $this->_trees = array_fill(1, $this->_tree_size, 0);
        $this->_lazy_values = array_fill(1, $this->_tree_size, 0);
    }

    /**
     * @param int $leaf_pos
     * @param int $leaf_value
     */
    public function update(int $leaf_pos, int $leaf_value): void {
        $value_cur = $this->query($leaf_pos, $leaf_pos + 1, 1, 0, $this->getLeafSize());

        // 内部的に遅延評価セグメント木を使用
        $value_delta = $leaf_value - $value_cur;
        if ($value_delta !== 0) {
            $this->rangeUpdate($leaf_pos, $leaf_pos + 1, $value_delta, 1, 0, $this->getLeafSize());
        }
    }

    /**
     * @param int $leaf_left_pos
     * @param int $leaf_right_pos
     * @param int $add_value
     * @param int $segment_root_pos
     * @param int $segment_left_pos
     * @param int $segment_right_pos
     */
    public function rangeUpdate(
        int $leaf_left_pos,
        int $leaf_right_pos,
        int $add_value,
        int $segment_root_pos,
        int $segment_left_pos,
        int $segment_right_pos
    ): void {
        // 全部含まない
        if ($leaf_right_pos <= $segment_left_pos || $segment_right_pos <= $leaf_left_pos) {
            return;
        }

        // 全部含む
        if ($leaf_left_pos <= $segment_left_pos && $segment_right_pos <= $leaf_right_pos) {
            $this->apply($segment_root_pos, $add_value);
            return;
        }

        // 子へ遅延を伝搬
        $this->pushDown($segment_root_pos);

        $segment_middle_pos = intdiv($segment_left_pos + $segment_right_pos, 2);
        $this->rangeUpdate($leaf_left_pos, $leaf_right_pos, $add_value, $segment_root_pos * 2, $segment_left_pos, $segment_middle_pos);
        $this->rangeUpdate($leaf_left_pos, $leaf_right_pos, $add_value, $segment_root_pos * 2 + 1, $segment_middle_pos, $segment_right_pos);

        $child_left_pos = $segment_root_pos * 2;
        $child_right_pos = $segment_root_pos * 2 + 1;
        $this->_trees[$segment_root_pos] = min($this->_trees[$child_left_pos] ?? PHP_INT_MAX, $this->_trees[$child_right_pos] ?? PHP_INT_MAX);
    }

    /**
     * @param int $leaf_left_pos
     * @param int $leaf_right_pos
     * @param int $segment_root_pos
     * @param int $segment_left_pos
     * @param int $segment_right_pos
     * @return int
     */
    public function query(
        int $leaf_left_pos,
        int $leaf_right_pos,
        int $segment_root_pos,
        int $segment_left_pos,
        int $segment_right_pos
    ): int {
        // 全部含まない
        if ($leaf_right_pos <= $segment_left_pos || $segment_right_pos <= $leaf_left_pos) {
            return PHP_INT_MAX;
        }

        // 全部含む
        if ($leaf_left_pos <= $segment_left_pos && $segment_right_pos <= $leaf_right_pos) {
            return $this->_trees[$segment_root_pos];
        }

        // 子へ遅延を伝搬
        $this->pushDown($segment_root_pos);

        $segment_middle_pos = intdiv($segment_left_pos + $segment_right_pos, 2);
        $left = $this->query($leaf_left_pos, $leaf_right_pos, $segment_root_pos * 2, $segment_left_pos, $segment_middle_pos);
        $right = $this->query($leaf_left_pos, $leaf_right_pos, $segment_root_pos * 2 + 1, $segment_middle_pos, $segment_right_pos);

        return min($left, $right);
    }

    /**
     * 現在ノードにを計算し、遅延を典範
     * @param int $segment_root_pos
     * @param int $add_value
     */
    private function apply(int $segment_root_pos, int $add_value): void {
        $this->_trees[$segment_root_pos] += $add_value;
        $this->_lazy_values[$segment_root_pos] += $add_value;
    }

    /**
     * 子へ遅延を伝搬
     * @param int $segment_root_pos
     */
    private function pushDown(int $segment_root_pos): void {
        $lazy_value = $this->_lazy_values[$segment_root_pos] ?? 0;

        if ($lazy_value === 0) {
            return;
        }

        $child_left_pos = $segment_root_pos * 2;
        $child_right_pos = $segment_root_pos * 2 + 1;

        if ($child_left_pos <= $this->_tree_size) {
            $this->apply($child_left_pos, $lazy_value);
        }
        if ($child_right_pos <= $this->_tree_size) {
            $this->apply($child_right_pos, $lazy_value);
        }

        // 自己の遅延を初期化
        $this->_lazy_values[$segment_root_pos] = 0;
    }
}
