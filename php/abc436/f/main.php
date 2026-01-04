<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$bs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

asort($bs);

print_r($bs);

$st = new SegmentTree($n);
$ans = 0;
foreach ($bs as $pos => $b) {
    $st->update($pos, $b);

    $left_cnt = searchLeft($st, $pos, $b);
    $right_cnt = searchRight($st, $pos, $b);

    echo $pos, ' ', $left_cnt, ' ', $right_cnt . PHP_EOL;
    $ans += ($pos - $left_cnt + 1) * ($right_cnt - $pos);
    // TODO 2 ** のパターン
}
echo $ans . PHP_EOL;

function searchLeft($st, int $pos, int $b): int {
    $ok = $pos;
    $ng = -1;
    while($ok - $ng > 1) {
        $mid = intdiv($ok + $ng, 2);
        if($st->query($mid, $pos + 1, 1, 0, $st->getLeafSize()) === $b) {
            $ok = $mid;
        } else {
            $ng = $mid;
        }
    }

    return $ok;
}

function searchRight($st, int $pos, int $b): int {
    global $n;
    $ok = $pos + 1;
    $ng = $n + 1;
    while($ng - $ok > 1) {
        $mid = intdiv($ok + $ng, 2);
        if($st->query($pos, $mid + 1, 1, 0, $st->getLeafSize()) === $b) {
            $ok = $mid;
        } else {
            $ng = $mid;
        }
    }

    $ok;
    return $ok;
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
        int $segment_root_pos,
        int $segment_left_pos,
        int $segment_right_pos
    ): int
    {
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
}


