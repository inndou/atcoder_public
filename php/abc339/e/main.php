<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $d] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$a_max = 5 * 10 ** 5 + 1; // TODO
//$a_max = 121; // TODO

$st = new SegmentTree($a_max);
for($i = 0; $i < $n; $i++) {
    $a = $as[$i] - 1;
    $max = $st->query($a - $d, $a + $d + 1, 1, 0, $st->getLeafSize());
    $st->update($a, $max + 1);
}
//$trees = $st->getLeafSize();
echo $st->query(0, $a_max - 1, 1, 0, $st->getLeafSize()) . PHP_EOL;









//$a_max = max($as);
//$segment_tree = new SegmentTree($a_max);
//for($i = 0; $i < $n; $i++) {
//    $a = $as[$i] - 1;
//    $max = $segment_tree->query($a - $d, $a + $d + 1, 1, 0, $segment_tree->getLeafSize());
//    $segment_tree->update($a, $max + 1);
//}
//
//echo $segment_tree->query(0, $a_max + 1, 1, 0, $segment_tree->getLeafSize()) . PHP_EOL;









class SegmentTree
{
    private int $_leaf_size;
    private array $_trees;

    /**
     * @return int
     */
    public function getLeafSize(): int
    {
        return $this->_leaf_size;
    }


    /**
     * @param int $n
     */
    public function __construct(int $n)
    {
        $this->_leaf_size = 1;
        while ($this->_leaf_size < $n) {
            $this->_leaf_size *= 2;
        }

        // 完全二分木(1-indexed)
        $tree_size = $this->_leaf_size * 2 - 1;
        $this->_trees = array_fill(1, $tree_size, 0);
    }

    /**
     * @param int $leaf_pos
     * @param int $leaf_value
     */
    public function update(int $leaf_pos, int $leaf_value): void
    {
        // 初期値
        $child_pos = $leaf_pos + $this->_leaf_size;
        $this->_trees[$child_pos] = $leaf_value;

        while ($child_pos> 1) {
            // 完全二分木類似(1-indexed)
            $parent_pos = intdiv($child_pos, 2);

            // 子の値を反映して上昇
            $child_left_pos = $parent_pos * 2;
            $child_right_pos = $parent_pos * 2 + 1;
            $parent_value = max($this->_trees[$child_left_pos], $this->_trees[$child_right_pos]);
            $this->_trees[$parent_pos] = $parent_value;

            $child_pos = $parent_pos;
        }
    }

    /**
     * 区間クエリの実行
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
    ): int
    {
        // 全部含まない
        if ($leaf_right_pos <= $segment_left_pos || $segment_right_pos <= $leaf_left_pos) {
            return PHP_INT_MIN;
        }

        // 全部含む
        if ($leaf_left_pos <= $segment_left_pos && $segment_right_pos <= $leaf_right_pos) {
            return $this->_trees[$segment_root_pos];
        }

        // 再帰処理
        // intdivは数学的にはいらないが、計算上の浮動小数点の防止のために設定
        $segment_middle_pos = intdiv($segment_left_pos + $segment_right_pos, 2);
        $left = $this->query($leaf_left_pos, $leaf_right_pos, $segment_root_pos * 2, $segment_left_pos, $segment_middle_pos);
        $right = $this->query($leaf_left_pos, $leaf_right_pos, $segment_root_pos * 2 + 1, $segment_middle_pos, $segment_right_pos);

        return max($left, $right);
    }

    public function getTrees(): array {
        return $this->_trees;
    }
}


// TODO 20250922 セグ木による動的計画法。実装の速度はok
// TODO 20251224 特に問題なく実装できるが、慣れるためにしばらくはretryのゾーンに入れている



