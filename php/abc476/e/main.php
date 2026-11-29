<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
$ps = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$poss = array_flip($ps);

$st_min = new SegmentTreeMin($n);
$st_max = new SegmentTreeMax($n);

for($i = 0; $i < $n; $i++) {
    $p = $ps[$i];
    $st_min->update($i, $p);
    $st_max->update($i, $p);
}

for($i = 0; $i < $m; $i++) {
    [$l, $r] = fscanf(STDIN, "%d %d");
    $min_value = $st_min->query($l - 1, $r);
    $max_value = $st_max->query($l - 1, $r);
//    echo $min_value, ' ', $max_value . PHP_EOL;

    $pos_min = $poss[$min_value];
    $pos_max = $poss[$max_value];
//    echo $pos_min, ' ', $pos_max . PHP_EOL;

    $st_min->update($pos_min, $max_value);
    $st_max->update($pos_min, $max_value);
    $st_min->update($pos_max, $min_value);
    $st_max->update($pos_max, $min_value);

    $poss[$min_value] = $pos_max;
    $poss[$max_value] = $pos_min;
//    echo PHP_EOL;
//    for($j = 0; $j < $n; $j++) {
//        echo $st_min->query($j, $j + 1) . PHP_EOL;
//    }
}

$anss = [];
for($j = 0; $j < $n; $j++) {
    $anss[] = $st_min->query($j, $j + 1);
}
echo implode(' ', $anss) . PHP_EOL;




class SegmentTreeMax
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
        $this->_trees = array_fill(1, $tree_size, PHP_INT_MIN);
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
        int $segment_root_pos = 1,
        int $segment_left_pos = 0,
        int $segment_right_pos = -1
    ): int
    {
        // 初期値
        if ($segment_right_pos === -1) {
            $segment_right_pos = $this->getLeafSize();
        }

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

    /**
     * @return array
     */
    public function getTrees(): array {
        return $this->_trees;
    }
}


class SegmentTreeMin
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
        $this->_trees = array_fill(1, $tree_size, PHP_INT_MAX);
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
            $parent_value = min($this->_trees[$child_left_pos], $this->_trees[$child_right_pos]);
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
        // 初期値
        if ($segment_right_pos === -1) {
            $segment_right_pos = $this->getLeafSize();
        }

        // 全部含まない
        if ($leaf_right_pos <= $segment_left_pos || $segment_right_pos <= $leaf_left_pos) {
            return PHP_INT_MAX;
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

        return min($left, $right);
    }

    /**
     * @return array
     */
    public function getTrees(): array {
        return $this->_trees;
    }
}
