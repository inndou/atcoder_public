<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m, $k] = fscanf(STDIN, "%d %d %d");
[$x, $y] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
$bs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

sort($as);
sort($bs);

$bit = new BinaryIndexedTree($n);
for($i = 0; $i < $n; $i++) {
    $bit->update($i, $as[$i]);
}


$ans = $bit->lowerBoundByPrefixSum($x) + 1;
for($i = 0; $i < $m; $i++) {
    $b = $bs[$i];
    if($k * $y >= $b) { // $bを買う
        $y -= intdiv($b + $k - 1, $k);
        $x += intdiv($b + $k - 1, $k) * $k - $b;

        $ans = max($ans, $bit->lowerBoundByPrefixSum($x) + $i + 2);
    } else {
//        $ans = max($ans, $bit->lowerBoundByPrefixSum($x) + $i);
        break;
    }
}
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
        $step_start = 1;
        while ($step_start * 2 <= $this->_tree_size) {
            $step_start *= 2;
        }

        // 二分探索
        $index_pre = 0;
        for($step = $step_start; $step > 0; $step >>= 1) {
            $index_cur = $index_pre + $step;
            if ($index_cur <= $this->_tree_size && $this->_trees[$index_cur] <
$value) { // 値が最小値を超えた場合、スキップ(さらに1/2の探索となる)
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

