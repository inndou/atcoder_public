<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $q] = fscanf(STDIN, "%d %d");
[$s] = fscanf(STDIN, "%s");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$diffs = [];
$segment_tree = new SegmentTree($n - 1);
for($i = 0; $i < $n - 1; $i++) {
    $diffs[$i] = ($s[$i] === $s[$i + 1]) ? 0 : 1;
    $segment_tree->update($i, $diffs[$i]);
}


for($i = 0; $i < $q; $i++ ) {
    [$query, $l, $r] = fscanf(STDIN, "%d %d %d");
    $l--;
    $r--;

    if($query === 1) {
        if($l !== 0) {
            if($diffs[$l - 1] === 0) {
                $diffs[$l - 1] = 1;
                $segment_tree->update($l - 1, 1);
            } else {
                $diffs[$l - 1] = 0;
                $segment_tree->update($l - 1, 0);
            }
        }
        if($r !== $n - 1) {
            if($diffs[$r] === 0) {
                $diffs[$r] = 1;
                $segment_tree->update($r, 1);
            } else {
                $diffs[$r] = 0;
                $segment_tree->update($r, 0);
            }
        }
    } else {
        $sum = $segment_tree->query($l, $r, 1, 0, $segment_tree->getLeafSize());
        $diff = $r - $l;
//        echo $sum . PHP_EOL;
//        echo $diff . PHP_EOL;
        if($sum === $diff) {
            echo 'Yes' . PHP_EOL;
        } else {
            echo 'No' . PHP_EOL;
        }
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
     * @param int $segment_left_pos
     * @param int $segment_right_pos
     * @param int $segment_root_pos
     * @return int
     */
    public function query(
        int $leaf_left_pos,
        int $leaf_right_pos,
        int $segment_root_pos, // TODO
        int $segment_left_pos,
        int $segment_right_pos
    ): int
    {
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
}



// TODO 20250918 差分配列の1,2を入れ替えた場合、一番左右の値しか変化しない
