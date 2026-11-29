<?php

[$n] = fscanf(STDIN, "%d");
[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$cums = array_fill(0, $n + 1, 0);
$min = 0;
for($i = 1; $i < $n + 1; $i++) {
    $coupon = 0;
    if($s[$i - 1] === 'A') {
        $coupon = 1;
    } else if($s[$i - 1] === 'B') {
        $coupon = -1;
    }
    $cums[$i] = $cums[$i - 1] + $coupon;
    $min = min($min, $cums[$i]);
}

//print_r($cums);
//echo $min . PHP_EOL;

for($i = 0; $i < $n + 1; $i++) {
    $cums[$i] += - $min;
}

$bit = new BinaryIndexedTree($n);
$ans = 0;
for($i = 0; $i < $n + 1; $i++) {
    $sum = $bit->query($cums[$i] - 1);
//    cf.  自身を除くため最初に行う
//    $ans += $i - $sum;
    $ans += $sum;
    $bit->update($cums[$i], 1);
}
//print_r($bit->getTrees());
echo $ans . PHP_EOL;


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
     * 0-indexed
     * (累積和のbisect_leftと同じインデックス)
     * kth(集合を 0/1 の配列として見たときの k 番目の 1)に類似(インデックスが一つずれる)
     * @param int $value
     * @return int
     */
    public function lowerBoundByPrefixSum(int $value): int {
        // 二分探索
        $index_pre = 0;
        for ($step = $this->_tree_size; $step > 0; $step = intdiv($step, 2)) {
            $index_cur = $index_pre + $step;
            if ($index_cur <= $this->_tree_size && $this->_trees[$index_cur] < $value) { // 値が最小値を超えた場合、スキップ(さらに1/2の探索となる)
                $value -= $this->_trees[$index_cur];
                $index_pre = $index_cur;
            }
        }
        return $index_pre;
    }

    /**
     * @return array
     */
    public function getTrees(): array {
        return $this->_trees;
    }
}




// TODO 20260118 A -Bの個数の累積和
//   → 転倒数
//     → 累積和の先頭の0からスタートして、現在の値-1までの和を取る