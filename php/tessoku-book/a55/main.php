<?php

[$q] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$query_alls = [];
$x_uniques = [];
while ($stdin = trim(fgets(STDIN))) {
	$queries = array_map('intval', explode(' ', $stdin));
    $query_alls[] = $queries;
    $x = $queries[1];
    $x_uniques[] = $x;
}

$x_uniques = array_unique($x_uniques);
sort($x_uniques);
$x_unique_ranks = array_flip($x_uniques);
$x_number = count($x_uniques);
//print_r($x_uniques);
//print_r($x_unique_ranks);

$bit = new BinaryIndexedTree($x_number);
$exist_number = 0;
for($i = 0; $i < $q; $i++) {
    $queries = $query_alls[$i];
    $x = $queries[1];
    $x_unique_rank = $x_unique_ranks[$x];
    if($queries[0] === 1) {
        $exist_number++;
        $bit->update($x_unique_rank, 1);
    } else if($queries[0] === 2) {
        $exist_number--;
        $bit->update($x_unique_rank, -1);
    } else {
//        $index_pre = getIndexPre($bit, $x_unique_rank);
        $index_next = getIndexNext($bit, $x_unique_rank, $exist_number);
        if($index_next === -1) {
            echo -1 . PHP_EOL;
            continue;
        }
        echo $x_uniques[$index_next] . PHP_EOL;
    }
}

/**
 * $index以下の前の$index
 * @param BinaryIndexedTree $bit
 * @param int $index
 * @return int
 */
function getIndexPre(BinaryIndexedTree $bit, int $index): int {
    // $sum = $bit->query($index - 1); // 未満の場合
    $sum = $bit->query($index); // 以下の場合
    if($sum <= 0) {
        return -1;
    }
    return $bit->lowerBoundByPrefixSum($sum);
}

/**
 * $index以上の次の$index
 * @param BinaryIndexedTree $bit
 * @param int $index
 * @param int $exist_number
 * @return int
 */
function getIndexNext(BinaryIndexedTree $bit, int $index, int $exist_number): int {
    // $sum = $bit->query($index); // より大きい場合
    $sum = $bit->query($index - 1); // 以上の場合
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
