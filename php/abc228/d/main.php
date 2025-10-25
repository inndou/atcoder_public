<?php

[$q] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];

$n = 1048577;

$bit = new BinaryIndexedTree($n);

//for ($i = 0; $i < $n; $i++) {
//    $bit->add($i, -1);
//}

$as = array_fill(0, $n, -1);

while ($stdin = trim(fgets(STDIN))) {
	[$t, $x] = array_map('intval', explode(' ', $stdin));

    if($t === 1) {
        $h = $x;
        $pos = $h % $n;
        $suffix_count = $bit->rangeSum($pos, $n - 1);
        if($suffix_count > 0) {
            $target = $target = ($h > 0 ? $bit->query($h - 1) : 0) + 1;
        } else {
            $target = 1;
        }
    } else {
        $pos = $x % $n;
        echo $as[$pos] . PHP_EOL;
    }

    $pos = $bit->lowerBound($target);
    $as[$pos] = $x;
    $bit->update($pos, -1); // -1
}




class BinaryIndexedTree {
    private int $_n;
    private array $_trees;

    public function __construct(int $n) {
        $this->_n = $n;
        // 1-indexed
        $this->_trees = array_fill(1, $n + 1, 0);
        for ($i = 1; $i <= $n; $i++) {
            // i & -i が、そのノードが管理する区間長
            $this->_trees[$i] = $i & -$i;
        }
    }

    /**
     * @see https://qiita.com/iorn121/items/d3c24c4d4b014531b782
     * @param int $pos
     * @param int $value
     * @return void
     */
    public function add(int $pos, int $value): void {
        // 次に更新すべきindexを計算
        // -$indexは、$indexをビット反転して +1(ex. 110 → 001 → 110, 1100 → 0011 → 0100)
        // $index & -$index(ex. 110 & 010 → 010, 1100 & 0100 → 0100)
        // $index & -$index は $indexの1ビットの最下位を返す
        // (そのビットの大きさだけジャンプ)
        for ($index = $pos + 1; $index <= $this->_n; $index += $index & -$index) {
            $this->_trees[$index] += $value;
        }
    }

    /**
     * @see https://qiita.com/iorn121/items/d3c24c4d4b014531b782
     * @param int $right_pos
     * @return int
     */
    public function sum(int $right_pos): int {
        $sum = 0;
        // 次に更新すべきindexを計算
        for ($index = $right_pos + 1; $index > 0; $index -= $index & -$index) {
            $sum += $this->_trees[$index];
        }
        return $sum;
    }

    /**
     * @param int $left_pos
     * @param int $right_pos
     * @return int
     */
    public function rangeSum(int $left_pos, int $right_pos): int {
        if ($left_pos >= $right_pos) {
            return 0;
        }
        return
            $this->sum($right_pos - 1)
            - ($left_pos > 0 ? $this->sum($left_pos - 1) : 0);
    }

    /**
     * @param int $value
     * @return int
     */
    public function lowerBound(int $value): int {
        $i = 1;
        // $n以下の最小の 2 のべき乗
        while (($i << 1) <= $this->_n) {
            $i <<= 1;
        }

        $index_pre = 0;
        for ($step = $i; $step > 0; $step >>= 1) {
            $index_cur = $index_pre + $step;
            if ($index_cur <= $this->_n && $this->_trees[$index_cur] < $value) {
                $value -= $this->_trees[$index_cur];
                $index_pre = $index_cur;
            }
        }
        return $index_pre;
    }
}

//for ($i = 0; $i < $q; $i++) {
//    $queries = array_map('intval', explode(' ', trim(fgets(STDIN))));
//    if ($queries[0] === 0) {
//        $p = $queries[1];
//        $x = $queries[2];
//        $bit->add($p, $x);
//    } else {
//        $l = $queries[1];
//        $r = $queries[2];
//        echo $bit->rangeSum($l, $r). PHP_EOL;
//    }
//}

