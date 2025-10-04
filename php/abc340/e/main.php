<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
$bs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$segment_tree = new SegmentTree($n);
$a_pre = $as[0];
$segment_tree->update(0, $as[0]);
for($i = 1; $i < $n; $i++) {
    $a_cur = $as[$i];
    $add = $a_cur - $a_pre;
    $segment_tree->update($i, $add);
    $a_pre = $a_cur;
}
echo $segment_tree->query(0, 1, 1, 0, $segment_tree->getLeafSize()) . PHP_EOL;
echo $segment_tree->query(0, 2, 1, 0, $segment_tree->getLeafSize()) . PHP_EOL;
echo $segment_tree->query(0, 3, 1, 0, $segment_tree->getLeafSize()) . PHP_EOL;
echo $segment_tree->query(0, 4, 1, 0, $segment_tree->getLeafSize()) . PHP_EOL;
echo $segment_tree->query(0, 5, 1, 0, $segment_tree->getLeafSize()) . PHP_EOL;
echo PHP_EOL;
for($i = 0; $i < $m; $i++) {
    $b_pos = $bs[$i];
    // $b_cur を全部取得
    $x = $segment_tree->query(0, $b_pos + 1, 1, 0, $segment_tree->getLeafSize());

    // $b_cur を0に変更
    $segment_tree->update($b_pos, -$x); // TODO 現在地の取得とマイナス
    $segment_tree->update($b_pos + 1, +$x);

    echo $segment_tree->query(0, 1, 1, 0, $segment_tree->getLeafSize()) . PHP_EOL;
    echo $segment_tree->query(0, 2, 1, 0, $segment_tree->getLeafSize()) . PHP_EOL;
    echo $segment_tree->query(0, 3, 1, 0, $segment_tree->getLeafSize()) . PHP_EOL;
    echo $segment_tree->query(0, 4, 1, 0, $segment_tree->getLeafSize()) . PHP_EOL;
    echo $segment_tree->query(0, 5, 1, 0, $segment_tree->getLeafSize()) . PHP_EOL;
    echo PHP_EOL;

    $start_pos = ($x) % $n;
    $start = $segment_tree->query($start_pos, $start_pos + 1, 1, 0, $segment_tree->getLeafSize());
    $segment_tree->update($start_pos, $start + 1);

    $end_pos = ($x + $b_pos) % $n;
    $end = $segment_tree->query($end_pos, $end_pos + 1, 1, 0, $segment_tree->getLeafSize());
    $segment_tree->update($end_pos, $end - 1);

    echo "{$b_pos}:{$x} - {$start_pos} - {$end_pos}" . PHP_EOL;
    // imos ループをカウントする パターン分け + $b_cur // $n 全部+

    echo $segment_tree->query(0, 1, 1, 0, $segment_tree->getLeafSize()) . PHP_EOL;
    echo $segment_tree->query(0, 2, 1, 0, $segment_tree->getLeafSize()) . PHP_EOL;
    echo $segment_tree->query(0, 3, 1, 0, $segment_tree->getLeafSize()) . PHP_EOL;
    echo $segment_tree->query(0, 4, 1, 0, $segment_tree->getLeafSize()) . PHP_EOL;
    echo $segment_tree->query(0, 5, 1, 0, $segment_tree->getLeafSize()) . PHP_EOL;
    echo PHP_EOL;
    exit;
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
        int $segment_root_pos,
        int $segment_left_pos,
        int $segment_right_pos
    ): int {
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

// TODO 20250926 考察 bidにimos法で東郎くして、区間和で取得
// TODO 20250926 区間加算・点取得のsegtreeの作成・遅延segtree


