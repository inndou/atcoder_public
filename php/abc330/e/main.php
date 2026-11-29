<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $q] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));

$bit_max = 10 ** 5 * 2 + 100;
//$bit_max = 8; // TODO

$bit = new BinaryIndexedTree($bit_max);
$dists = [];
for($i = 0; $i < $n; ++$i) {
//    print_r($bit->getTrees());
    $a = $as[$i];
    $dists[$a] ??= 0;
    $dists[$a]++;
    $value = $bit->query($a) - $bit->query($a - 1);
    if($value === 0) {
        $bit->update($a, 1);
    }
}


for($j = 0; $j < $q; $j++) {
    [$i, $x] = fscanf(STDIN, "%d %d");
    $i--; $x;
    $a = $as[$i];
    $dists[$a]--;
    $as[$i] = $x;
    $dists[$x] ??= 0;
    $dists[$x]++;
    // $distの更新
    if($dists[$a] === 0) {
        $bit->update($a, -1);
    }
    // $bitの更新
    if($x <= $bit_max) {
        $value = $bit->query($x) - $bit->query($x - 1);
        if ($value === 0) {
            $bit->update($x, 1);
        }
    }

//    print_r($bit->getTrees());

    // mex
    $ok = -1;
    $ng = $bit_max - 1;
    while($ng - $ok > 1) {
        $mid = intdiv($ok + $ng, 2);
        if($bit->query($mid - 1) === $mid) {
            $ok = $mid;
        } else {
            $ng = $mid;
        }
    }
    echo $ok . PHP_EOL;
}




// TODO $bit を$stで取るときの位置がずれていない？











//$a_dists = [];
//for($i = 0; $i < $n; $i++) {
//    $a_dists[$as[$i]] ??= 0;
//    $a_dists[$as[$i]]++;
//}
//
//$bit = new BinaryIndexedTree($n);
//for($i = 0; $i < $n; $i++) {
//    if(isset($a_dists[$i]) === false) {
//        $bit->update($i, 1);
//    }
//}
//
//for($j = 0; $j < $q; $j++) {
//    [$i, $x] = fscanf(STDIN, "%d %d");
//    $i--;
//    $a = $as[$i];
//
//    if ($a === $x) {
//        $total_missing = $bit->query($n - 1);
//        echo ($total_missing === 0 ? $n : $bit->lowerBound(1)) . PHP_EOL;
//        continue;
//    }
//
//    $a_pre = $a_dists[$a];            // 必ず >=1
//    $x_pre = $a_dists[$x] ?? 0;
//
//    $as[$i] = $x;
//    $a_dists[$a] = $a_pre - 1;
//    $a_dists[$x] = $x_pre + 1;
//
//    if ($a < $n && $a_pre > 0 && $a_dists[$a] === 0) {
//        $bit->update($a, +1);
//    }
//    if ($x < $n && $x_pre === 0 && $a_dists[$x] > 0) {
//        $bit->update($x, -1);
//    }
//
//
//    $total_missing = $bit->query($n - 1);
//    if($total_missing === 0) { // 全部埋まっている
//        echo $n . PHP_EOL;
//    } else {
//        echo $bit->lowerBound(1) . PHP_EOL;
//    }
//}
//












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
     * bisect_leftと同じインデックス
     * @param int $value
     * @return int
     */
    public function lowerBound(int $value): int {
        $i = 1;
        // $n以下の最小の2 ** 〇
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

    public function getTrees(): array {
        return $this->_trees;
    }
}


















////$ixs = [];
//$a_dists = [];
//$segment_tree = new SegmentTree($n + 1, fn($a, $b) => min($a, $b), 0);
//foreach($as as $a) {
//    $a_dists[$a] ??= 0;
//    $a_dists[$a]++;
//    if ($a <= $n) {
//        $segment_tree->update($a, 1);
//    }
//}
//
//while ($stdin = trim(fgets(STDIN))) {
//    [$i, $x] = array_map('intval', explode(' ', $stdin));
//    $a_pre = $as[$i - 1];
//
//    if ($x === $a_pre) {
//        echo $segment_tree->query() . "\n";
//        continue;
//    }
//
//    $a_dists[$a_pre]--;
//    if ($a_pre <= $n && $a_dists[$a_pre] === 0) {
//        $segment_tree->update($a_pre, 0);
//    }
//
//    $as[$i - 1] = $x;
//    $a_cur = $as[$i - 1];
//    $a_dists[$a_cur] ??= 0;
//    $a_dists[$a_cur]++;
//    if ($x <= $n && $a_dists[$x] === 1) {
//        $segment_tree->update($x, 1);
//    }
//
//    echo $segment_tree->query() . PHP_EOL;
//}
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//class SegmentTree
//{
//    private int $_leaf_size;
//    private array $_trees;
//    /**
//     * @var callable
//     */
//    private $_operation;
//    private int $_initail_value;
//
//    /**
//     * @param int $n
//     * @param callable $operation
//     * @param int $initial_value
//     */
//    public function __construct(int $n, callable $operation, int $initial_value)
//    {
//        $this->_operation  = $operation;
//        $this->_initail_value = $initial_value;
//
//        $this->_leaf_size = 1;
//        while ($this->_leaf_size < $n) {
//            $this->_leaf_size <<= 1;
//        }
//
//        // 完全二分木(1-indexed)
//        $tree_size = $this->_leaf_size * 2;
//        $this->_trees = array_fill(1,  $tree_size, 0);
//    }
//
//    /**
//     * @param array $array
//     * @param callable $operation
//     * @param int $initial_value
//     * @return self
//     */
//    public static function fromArray(array $array, callable $operation, int $initial_value): self
//    {
//        $segment_tree = new self(count($array), $operation, $initial_value);
//        // leaf
//        foreach ($array as $key => $value) {
//            $segment_tree->_trees[$segment_tree->_leaf_size + $key] = $value;
//        }
//
//        // leaf以外
//        for ($i = $segment_tree->_leaf_size - 1; $i >= 1; --$i) {
//            $segment_tree->_trees[$i] = $operation(
//                $segment_tree->_trees[2 * $i],
//                $segment_tree->_trees[2 * $i + 1]
//            );
//        }
//        return $segment_tree;
//    }
//
//    /**
//     * @param int $leaf_pos
//     * @param int $value
//     * @return void
//     */
//    public function update(int $leaf_pos, int $value): void
//    {
//        // 初期値
//        $child_pos = $leaf_pos + $this->_leaf_size;
//        $this->_trees[$child_pos] = $value;
//
//        $parent_pos = $child_pos;
//        while ($parent_pos > 1) {
//            // 完全二分木類似(1-indexed)
//            $parent_pos = (int)floor($child_pos / 2);
//
//            // 子の値を反映して上昇
//            $left_val = $this->_trees[$parent_pos * 2] ?? 0;
//            $right_val = $this->_trees[$parent_pos * 2 + 1] ?? 0;
//            $this->_trees[$parent_pos] = ($this->_operation)($left_val, $right_val);
//
//            $child_pos = $parent_pos;
//        }
//    }
//
//    /**
//     * [l, r)
//     * @param int $leaf_left_pos
//     * @param int $leaf_right_pos
//     * @return int
//     */
//    public function query(): int {
//        $leaf_root_pos = 1;
//        $leaf_pos = $leaf_root_pos;
//
//        while ($leaf_pos < $this->_leaf_size) {
//            $leaf_left_pos = $leaf_pos * 2;
//            $leaf_right_pos = $leaf_pos * 2 + 1;
//
//            if($this->_trees[$leaf_left_pos] === 0) {
//                $leaf_pos = $leaf_left_pos;
//            } else {
//                $leaf_pos = $leaf_right_pos;
//            }
//        }
//
//        return $leaf_pos % $this->_leaf_size;
//    }
//}

// TODO 20250831 mexはaの値がどんなに大きくても$n以下にはならない 事前の値を控える カウント更新 bit更新ができてなかったので x === a かつその値がもともと1個の場合にエラーが発生していた
// TODO 20251203 pythonの方はlowerBoundなしでやっているが、実質的にlowerBound(1)である
//   - PHPの場合、lowerBoundでやらない場合、TLEとなる(0と1の入れ替え)


