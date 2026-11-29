<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$xs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$xs[] = 0; // 初期値
$xs[] = PHP_INT_MAX;

// 座標圧縮
$x_uniques = $xs;
sort($x_uniques);
$x_uniques = array_values(array_unique($x_uniques));
$x_unique_ranks = array_flip($x_uniques);
//print_r($x_compressed);



// TODO bit
$x_unique_rank_num = count($x_unique_ranks);
$bit = new BinaryIndexedTree($x_unique_rank_num);
$bit->update(0, 1);
$dists = array_fill(0, $x_unique_rank_num, PHP_INT_MAX);
$sum = 0;
for($i = 0; $i < $n; $i++) { // 0, PHP_INT_MAXは除外
    $x = $xs[$i];
    $x_index = $x_unique_ranks[$x];
    $bit->update($x_index, 1);
    $index_pre = getIndexPre($bit, $x_index);
    $index_next = getIndexNext($bit, $x_index, $x_unique_rank_num);
//    echo $index_pre, ':', $index_next, PHP_EOL;
//    echo $xs[$index_pre], ':', $xs[$index_next], PHP_EOL;

    // left
    $left_value_pre = $dists[$index_pre] === PHP_INT_MAX ? 0 : $dists[$index_pre];
    $dists[$index_pre] = min($dists[$index_pre], $x_uniques[$x_index] - $x_uniques[$index_pre]);
    $sum += $dists[$index_pre] - $left_value_pre;
    // center
    $center_value_pre = $dists[$x_index] === PHP_INT_MAX ? 0 : $dists[$x_index];
    $dists[$x_index] = min($dists[$x_index], $x_uniques[$x_index] - $x_uniques[$index_pre]);
    if($index_next !== $x_unique_rank_num) {
        $dists[$x_index] = min($dists[$x_index], $x_uniques[$index_next] - $x_uniques[$x_index]);
    }
    $sum += $dists[$x_index] - $center_value_pre;
    // right
    if($index_next !== $x_unique_rank_num) {
        $right_value_pre = $dists[$index_next] === PHP_INT_MAX ? 0 : $dists[$index_next];
        $dists[$index_next] = min($dists[$index_next], $x_uniques[$index_next] - $x_uniques[$x_index]);
        $sum += $dists[$index_next] - $right_value_pre;
    }
//    print_r($dists);
    echo $sum . PHP_EOL;
}

/**
* $index以下の前の$index
* @param BinaryIndexedTree $bit
* @param int $index
* @return int
*/
function getIndexPre(BinaryIndexedTree $bit, int $index): int {
    $sum = $bit->query($index - 1); // 未満の場合
//    $sum = $bit->query($index); // 以下の場合
    if($sum <= 0) {
        return -1;
    }
    return $bit->lowerBoundByPrefixSum($sum);
}

/**
* $index以上の次の$index
* @param BinaryIndexedTree $bit
* @param int $index
* @param int $exist_number 今までに存在する数(挿入された数)
* @return int
*/
function getIndexNext(BinaryIndexedTree $bit, int $index, int $exist_number): int {
     $sum = $bit->query($index); // より大きい場合
//    $sum = $bit->query($index - 1); // 以上の場合
    if($sum >= $exist_number) {
        return -1;
    }
    return $bit->lowerBoundByPrefixSum($sum + 1);
}





class BinaryIndexedTree {
    private int $_tree_size;
    private array $_trees;

    public function __construct(int $n) {
        $this->_tree_size = $n;
        // 1-indexed
        $this->_trees = array_fill(1, $n, 0);
    }

    /**
     * @see https://qiita.com/iorn121/items/d3c24c4d4b014531b782
     * @param int $pos
     * @param int $value
     * @return void
     */
    public function update(int $pos, int $value): void {
        // 次に更新すべきindexを計算
        // -$indexは、$indexをビット反転して +1(ex. 110 → 001 → 010, 1100 → 0011 → 0100)
        // $index & -$index(ex. 110 & 010 → 010, 1100 & 0100 → 0100)
        // $index & -$index は $indexの1ビットの最下位を返す
        // (そのビットの大きさだけジャンプ)
        for ($index = $pos + 1; $index <= $this->_tree_size; $index += $index & -$index) {
            $this->_trees[$index] += $value;
        }
    }

    /**
     * @see https://qiita.com/iorn121/items/d3c24c4d4b014531b782
     * @param int $right_pos
     * @return int
     */
    public function query(int $right_pos): int {
        if($right_pos < 0) {
             return 0;
        }
        $sum = 0;
        // 次に更新すべきindexを計算
        for ($index = $right_pos + 1; $index >= 1; $index -= $index & -$index) {
            $sum += $this->_trees[$index];
        }
        return $sum;
    }


    /**
     * 累積和の$value以上となる最小のインデックスを戻す
     * (累積和のbisect_leftと同じインデックス)
     * kth(集合を 0/1 の配列として見たときの k 番目の 1)に類似(インデックスが一つずれる)
     * @param int $value
     * @return int
     */
    public function lowerBoundByPrefixSum(int $value): int {
        $i = 1;
        // $n以下の最小の2 ** 〇(実質的に末尾の要素)
        while ($i * 2 <= $this->_tree_size) {
            $i *= 2;
        }

        // 二分探索
        $index_pre = 0;
        for ($step = $i; $step > 0; $step = intdiv($step, 2)) {
            $index_cur = $index_pre + $step;
            if ($index_cur <= $this->_tree_size && $this->_trees[$index_cur] < $value) { // 値が最小値を超えた場合、スキップ(さらに1/2の探索となる)
                $value -= $this->_trees[$index_cur];
                $index_pre = $index_cur;
            }
        }
        return $index_pre;
    }
}













// TODO セグ木 + 二分探索
//$st = new SegmentTree($n + 2);
//$st->update($n + 1, PHP_INT_MAX); // 初期値
//$dists = [];
//
//$sum = 0;
//for($i = 0; $i < $n; $i++) { // 0, PHP_INT_MAXは除外
//    $value = $xs[$i];
//    $pos = $x_compressed[$value];
//    // 1点更新
//    $st->update($pos, $value);
//    // 取得
//    $left_pos = bisect_left($st, $value) - 1;
//    $left_value = $st->query(0, $left_pos, 1, 0, $st->getLeafSize());
//
//    $right_pos = bisect_right($st, $value);
//    $right_value = $st->query(0, $right_pos, 1, 0, $st->getLeafSize());
//
////    echo $left_value, ':', $value, ':', $right_value . PHP_EOL;
//
//    // 左
//    $value_pre = $dists[$x_compressed[$left_value]] ?? 0;
//    if($left_value !== PHP_INT_MAX) {
//        $dists[$x_compressed[$left_value]] = min($dists[$x_compressed[$left_value]] ?? PHP_INT_MAX, abs($value - $left_value));
//    }
//    if(isset($dists[$x_compressed[$left_value]])) {
//        $sum += $dists[$x_compressed[$left_value]] - $value_pre;
//    }
//
//    // 中央
//    $value_pre = $dists[$pos] ?? 0;
//    if($left_value !== PHP_INT_MAX) {
//        $dists[$pos] = min($dists[$pos] ?? PHP_INT_MAX, abs($value - $left_value));
//    }
//    if($right_value !== PHP_INT_MAX) {
//        $dists[$pos] = min($dists[$pos] ?? PHP_INT_MAX, abs($value - $right_value));
//    }
//    if(isset($dists[$pos])) {
//        $sum += $dists[$pos] - $value_pre;
//    }
//
//    // 右
//    $value_pre = $dists[$x_compressed[$right_value]] ?? 0;
//    if($right_value !== PHP_INT_MAX) {
//        $dists[$x_compressed[$right_value]] = min($dists[$x_compressed[$right_value]] ?? PHP_INT_MAX, abs($value - $right_value));
//    }
//    if(isset($dists[$x_compressed[$right_value]])) {
//        $sum += $dists[$x_compressed[$right_value]] - $value_pre;
//    }
//    echo $sum . PHP_EOL;
//}
//
////print_r($dists);
//
//function prevIndex(BinaryIndexedTree $bit, int $idx): ?int {
//    $cnt = $bit->sum($idx - 1);
//    if ($cnt <= 0) return null;
//    return $bit->lowerBoundByPrefixSum($cnt) - 1;
//}
//function nextIndex(BinaryIndexedTree $bit, int $idx, int $totalPresent): ?int {
//    $cnt = $bit->sum($idx);
//    if ($cnt >= $totalPresent) return null;
//    return $bit->lowerBoundByPrefixSum($cnt + 1) - 1;
//}
//
//
//class BinaryIndexedTree {
//    private int $_tree_size;
//    private array $_trees;
//
//    public function __construct(int $n) {
//        $this->_tree_size = $n;
//        // 1-indexed
//        $this->_trees = array_fill(1, $n, 0);
//    }
//
//    /**
//     * @see https://qiita.com/iorn121/items/d3c24c4d4b014531b782
//     * @param int $pos
//     * @param int $value
//     * @return void
//     */
//    public function update(int $pos, int $value): void {
//        // 次に更新すべきindexを計算
//        // -$indexは、$indexをビット反転して +1(ex. 110 → 001 → 010, 1100 → 0011 → 0100)
//        // $index & -$index(ex. 110 & 010 → 010, 1100 & 0100 → 0100)
//        // $index & -$index は $indexの1ビットの最下位を返す
//        // (そのビットの大きさだけジャンプ)
//        for ($index = $pos + 1; $index <= $this->_tree_size; $index += $index & -$index) {
//            $this->_trees[$index] += $value;
//        }
//    }
//
//    /**
//     * @see https://qiita.com/iorn121/items/d3c24c4d4b014531b782
//     * @param int $right_pos
//     * @return int
//     */
//    public function query(int $right_pos): int {
//        if($right_pos < 0) {
//             return 0;
//        }
//        $sum = 0;
//        // 次に更新すべきindexを計算
//        for ($index = $right_pos + 1; $index >= 1; $index -= $index & -$index) {
//            $sum += $this->_trees[$index];
//        }
//        return $sum;
//    }
//
//
//    /**
//     * 累積和の$value以上となる最小のインデックスを戻す
//     * (累積和のbisect_leftと同じインデックス)
//     * kth(集合を 0/1 の配列として見たときの k 番目の 1)に類似(インデックスが一つずれる)
//     * @param int $value
//     * @return int
//     */
//    public function lowerBoundByPrefixSum(int $value): int {
//        $i = 1;
//        // $n以下の最小の2 ** 〇(実質的に末尾の要素)
//        while ($i * 2 <= $this->_tree_size) {
//            $i *= 2;
//        }
//
//        // 二分探索
//        $index_pre = 0;
//        for ($step = $i; $step > 0; $step = intdiv($step, 2)) {
//            $index_cur = $index_pre + $step;
//            if ($index_cur <= $this->_tree_size && $this->_trees[$index_cur] < $value) { // 値が最小値を超えた場合、スキップ(さらに1/2の探索となる)
//                $value -= $this->_trees[$index_cur];
//                $index_pre = $index_cur;
//            }
//        }
//        return $index_pre;
//    }
//}
//
//
//
//function bisect_left(SegmentTree $st, int $target): int {
//    $ok = -1;
//    $ng = $st->getLeafSize();
//
//    while ($ng - $ok > 1) {
//        $mid = intdiv($ok + $ng, 2);
//        if ($st->query(0, $mid, 1, 0, $st->getLeafSize()) < $target) {
//            $ok = $mid;
//        } else {
//            $ng = $mid;
//        }
//    }
//
//    $ok++;
//    return $ok;
//}
//
//function bisect_right(SegmentTree $st, int $target): int {
//    $ok = $st->getLeafSize();
//    $ng = -1;
//
//    while ($ok - $ng > 1) {
//        $mid = intdiv($ok + $ng, 2);
//        if ($st->query(0, $mid, 1, 0, $st->getLeafSize()) > $target) {
//            $ok = $mid;
//        } else {
//            $ng = $mid;
//        }
//    }
//
////    $ok++;
//    return $ok;
//}
//
//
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
//        $tree_size = $this->_leaf_size * 2 - 1;
//        $this->_trees = array_fill(1, $tree_size, 0);
//    }
//
//    /**
//     * @param int $leaf_pos
//     * @param int $leaf_value
//     */
//    public function update(int $leaf_pos, int $leaf_value): void
//    {
//        // 初期値
//        $child_pos = $leaf_pos + $this->_leaf_size;
//        $this->_trees[$child_pos] = $leaf_value;
//
//        while ($child_pos> 1) {
//            // 完全二分木類似(1-indexed)
//            $parent_pos = intdiv($child_pos, 2);
//
//            // 子の値を反映して上昇
//            $child_left_pos = $parent_pos * 2;
//            $child_right_pos = $parent_pos * 2 + 1;
//            $parent_value = max($this->_trees[$child_left_pos], $this->_trees[$child_right_pos]);
//            $this->_trees[$parent_pos] = $parent_value;
//
//            $child_pos = $parent_pos;
//        }
//    }
//
//    /**
//     * 区間クエリの実行
//     * @param int $leaf_left_pos
//     * @param int $leaf_right_pos
//     * @param int $segment_root_pos
//     * @param int $segment_left_pos
//     * @param int $segment_right_pos
//     * @return int
//     */
//    public function query(
//        int $leaf_left_pos,
//        int $leaf_right_pos,
//        int $segment_root_pos,
//        int $segment_left_pos,
//        int $segment_right_pos
//    ): int
//    {
//        // 全部含まない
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
//        // intdivは数学的にはいらないが、計算上の浮動小数点の防止のために設定
//        $segment_middle_pos = intdiv($segment_left_pos + $segment_right_pos, 2);
//        $left = $this->query($leaf_left_pos, $leaf_right_pos, $segment_root_pos * 2, $segment_left_pos, $segment_middle_pos);
//        $right = $this->query($leaf_left_pos, $leaf_right_pos, $segment_root_pos * 2 + 1, $segment_middle_pos, $segment_right_pos);
//
//        return max($left, $right);
//    }
//
//    /**
//     * @return array
//     */
//    public function getTrees(): array {
//        return $this->_trees;
//    }
//}





// TODO 20260109 セグ木と二分探索によるkthの実装。TLEだがいい感じなので保存中
// TODO 差分のみ処理する発想はokだが、前回の最安根の方向が分からないので、覚えておく必要がある。
