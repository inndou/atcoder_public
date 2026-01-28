<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $q] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$st = new SegmentTree($n);
for($i = 0; $i < $n; $i++) {
    $a = $as[$i];
    $st->update($i, $a);
}

for($i = 0; $i < $q; $i++) {
    $queries = array_map('intval', explode(' ', trim(fgets(STDIN))));

    if($queries[0] === 1) {
        $x = $queries[1] - 1;
        $a_left = $st->query($x, $x + 1);
        $a_right = $st->query($x + 1, $x + 2);
        $st->update($x + 1, $a_left);
        $st->update($x, $a_right);
    } else {
//        print_r($st->getTrees());
        $l = $queries[1] - 1;
        $r = $queries[2] - 1;
        $value = $st->query($l, $r + 1);
        echo $value . PHP_EOL;
    }

}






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
            $parent_value = $this->_trees[$child_left_pos] + $this->_trees[$child_right_pos];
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
        int $segment_root_pos = 1,
        int $segment_left_pos = 0,
        int $segment_right_pos = -1
    ): int
    {
        if ($segment_right_pos === -1) {
            $segment_right_pos = $this->getLeafSize();
        }

        // 全部含まない
        if ($leaf_right_pos <= $segment_left_pos || $segment_right_pos <= $leaf_left_pos) {
            return 0;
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

        return $left + $right;
    }

    /**
     * @return array
     */
    public function getTrees(): array {
        return $this->_trees;
    }
}






//$st = new SegmentTree($n);
//for($i = 0; $i < $n; $i++) {
//    $a = $as[$i];
//    $st->update($i, $a);
//}
////print_r($st->getTrees());
//
//for($i = 0; $i < $q; $i++) {
//    $queries = array_map('intval', explode(' ', trim(fgets(STDIN))));
//
//    if($queries[0] === 1) {
//        $x = $queries[1] - 1;
//        $a_left = $st->query($x, $x + 1, 1, 0, $st->getLeafSize());
//        $a_right = $st->query($x + 1, $x + 2, 1, 0, $st->getLeafSize());
//        $st->update($x, $a_right);
//        $st->update($x + 1, $a_left);
//    } else if($queries[0] === 2) {
//        $l = $queries[1] - 1;
//        $r = $queries[2];
////        print_r($st->getTrees());
//        $ans = $st->query($l, $r, 1, 0, $st->getLeafSize());
//        echo $ans . PHP_EOL;
//
//    }
//}
