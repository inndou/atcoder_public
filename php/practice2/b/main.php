<?php

[$n, $q] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));

$bit = new BinaryIndexedTree($n);

foreach($as as $key => $a) {
    $bit->update($key, $a);
}

for($i = 0; $i < $q; $i++) {
    $queries = fscanf(STDIN, "%d %d %d");
    if($queries[0] === 0) {
        $p = $queries[1];
        $x = $queries[2];
        $bit->update($p, $x);

    } else {
        $l = $queries[1];
        $r = $queries[2];
        $l_val = $bit->query($l - 1);
        $r_val = $bit->query($r - 1);

        echo ($r_val - $l_val) . PHP_EOL;
    }
}



class BinaryIndexedTree {
    private int $_n;
    private array $_trees;


    public function __construct(int $n) {
        $this->_n = $n;
        $this->_trees = array_fill(0, $n + 1, 0); // TODO i-indexdd
    }

    public function add(int $pos, int $value) {
        for($i = $pos + 1; $i <= $this->_n; $i += $i & -$i) {
            $this->_trees[$i] += $value;
        }
    }

    public function sum(int $right_pos) {
        if($right_pos < 0) {
            return 0;
        }
        $sum = 0;
        for($i = $right_pos + 1; $i >= 1; $i -= $i & -$i) {
            $sum += $this->_trees[$i];
        }
        return $sum;
    }
}




//class BinaryIndexedTree {
//    private int $_n;
//    private array $_trees;
//
//    public function __construct(int $n) {
//        $this->_n = $n;
//        // 1-indexed
//        $this->_trees = array_fill(1, $n + 1, 0);
//    }
//
//    /**
//     * @see https://qiita.com/iorn121/items/d3c24c4d4b014531b782
//     * @param int $pos
//     * @param int $value
//     * @return void
//     */
//    public function add(int $pos, int $value): void {
//        // 次に更新すべきindexを計算
//        // -$indexは、$indexをビット反転して +1(ex. 110 → 001 → 110, 1100 → 0011 → 0100)
//        // $index & -$index(ex. 110 & 010 → 010, 1100 & 0100 → 0100)
//        // $index & -$index は $indexの1ビットの最下位を返す
//        // (そのビットの大きさだけジャンプ)
//        for ($index = $pos + 1; $index <= $this->_n; $index += $index & -$index) {
//            $this->_trees[$index] += $value;
//        }
//    }
//
//    /**
//     * @see https://qiita.com/iorn121/items/d3c24c4d4b014531b782
//     * @param int $right_pos
//     * @return int
//     */
//    public function sum(int $right_pos): int {
//        $sum = 0;
//        // 次に更新すべきindexを計算
//        for ($index = $right_pos + 1; $index > 0; $index -= $index & -$index) {
//            $sum += $this->_trees[$index];
//        }
//        return $sum;
//    }
//
//    /**
//     * @param int $left_pos
//     * @param int $right_pos
//     * @return int
//     */
//    public function rangeSum(int $left_pos, int $right_pos): int {
//        if ($left_pos >= $right_pos) {
//            return 0;
//        }
//        return
//            $this->sum($right_pos - 1)
//            - ($left_pos > 0 ? $this->sum($left_pos - 1) : 0);
//    }
//
//    /**
//     * @param int $value
//     * @return int
//     */
//    public function lowerBound(int $value): int {
//        $i = 1;
//        // $n以下の最小の 2 のべき乗
//        while (($i << 1) <= $this->_n) {
//            $i <<= 1;
//        }
//
//        $index_pre = 0;
//        for ($step = $i; $step > 0; $step >>= 1) {
//            $index_cur = $index_pre + $step;
//            if ($index_cur <= $this->_n && $this->_trees[$index_cur] < $value) {
//                $value -= $this->_trees[$index_cur];
//                $index_pre = $index_cur;
//            }
//        }
//        return $index_pre;
//    }
//}
//
//$bit = new BinaryIndexedTree($n);
//
//for ($i = 0; $i < $n; $i++) {
//    $bit->add($i, $as[$i]);
//}
//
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
