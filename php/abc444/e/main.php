<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

// 座標圧縮
$a_uniques = array_unique($as);
sort($a_uniques);
$a_unique_ranks = array_flip($a_uniques);



$j = 0;
$ans = 0;
for($i = 0; $i < $n; $i++) {
    $bit = new BinaryIndexedTree(count($a_uniques));
    if($j < $n) {
        $a_unique_rank = $a_unique_ranks[$as[$j]];
        $bit->update($a_unique_rank, 1);
    }

    if($j < $n && judge($bit, $a_unique_ranks[$as[$j]], $i - $j) === true) {
        $a_unique_rank = $a_unique_ranks[$as[$j]];
        $bit->update($a_unique_rank, 1);
        $j++;
    }

    if($j - $i > 0) {
        $ans = $j - $i;
    } else {
        $i++;
    }
}
echo $ans + count($as) . PHP_EOL;

function judge($bit, $a_unique_rank, $exist_number): bool {
    global $as, $d;
    $index_pre = getIndexPre($bit, $a_unique_rank);
    $index_next = getIndexNext($bit, $a_unique_rank, $exist_number);

    if($index_pre === -1 && $index_next === -1) {
        return true;
    }
    if($index_next !== -1) {
        if ($as[$index_next] - $as[$a_unique_rank] <= $d) {
        } else {
            return false;
        }
    }
    if($index_pre !== -1) {
        if ($as[$index_pre] - $as[$a_unique_rank] <= $d) {
        } else {
            return false;
        }
    }
    return true;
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