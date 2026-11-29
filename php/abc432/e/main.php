<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $q] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$max = 5 * 10 ** 5 + 1;
//$max = 8;

$cnt_st = new SegmentTree($max);
$sum_st = new SegmentTree($max);
for($i = 0; $i < $n; $i++) {
    $a = $as[$i];
    $sum_st_pre = $sum_st->query($a, $a + 1);
    $sum_st->update($a, $sum_st_pre + $a);
    $cnt_st_pre = $cnt_st->query($a, $a + 1);
    $cnt_st->update($a, $cnt_st_pre + 1);
}


for($i = 0; $i < $q; $i++) {
    $queries = array_map('intval', explode(' ', trim(fgets(STDIN))));

    if($queries[0] === 1) {
        $x = $queries[1] - 1; // key
        $y = $queries[2]; // value
        $a_pre = $as[$x];
        $as[$x] = $y;
        $a = $y;
        $sum_st_pre = $sum_st->query($a_pre, $a_pre + 1);
        $sum_st->update($a_pre, $sum_st_pre - $a_pre);
        $cnt_st_pre = $cnt_st->query($a_pre, $a_pre + 1);
        $cnt_st->update($a_pre, $cnt_st_pre - 1);

        $sum_st_pre = $sum_st->query($a, $a + 1);
        $sum_st->update($a, $sum_st_pre + $a);
        $cnt_st_pre = $cnt_st->query($a, $a + 1);
        $cnt_st->update($a, $cnt_st_pre + 1);
    } else {
//        print_r($sum_st);
//        print_r($cnt_st);

        $l = $queries[1] - 1; // key
        $r = $queries[2] - 1; // key

        if($l > $r) {
            echo $n * ($l + 1) . PHP_EOL;
        } else {
            $left = $cnt_st->query(0, $l + 1);
            $right = $cnt_st->query($r + 2, $max);
            $center = $sum_st->query($l + 1, $r + 2);
            echo $left * ($l + 1) + $right * ($r + 1) + $center . PHP_EOL;
        }
    }


}



class SegmentTree {
    private int $n;       // leaf size (power of 2)
    private array $t;     // 1-indexed or 0-indexedどちらでもよいが高速なのは0-index

    public function __construct(int $size) {
        $this->n = 1;
        while ($this->n < $size) $this->n <<= 1;

        // 0-indexed: [0 .. 2*n-1)
        $this->t = array_fill(0, $this->n * 2, 0);
    }

    public function update(int $pos, int $value): void {
        $i = $pos + $this->n;
        $this->t[$i] = $value;
        $i >>= 1;
        while ($i > 0) {
            $this->t[$i] = $this->t[$i*2] + $this->t[$i*2 + 1];
            $i >>= 1;
        }
    }

    // sum on [l, r)
    public function query(int $l, int $r): int {
        $l += $this->n;
        $r += $this->n;
        $res = 0;
        while ($l < $r) {
            if ($l & 1) $res += $this->t[$l++];
            if ($r & 1) $res += $this->t[--$r];
            $l >>= 1;
            $r >>= 1;
        }
        return $res;
    }
}



//$ylrs = [];
//$query_alls = [];
//for($i = 0; $i < $q; $i++) {
//    $queries = fscanf(STDIN, "%d %d %d");
//    if($queries[0] === 1) {
//        $x = $queries[1];
//        $y = $queries[2];
//        $ylrs[] = $y;
//
//    } else {
//        $l = $queries[1];
//        $r = $queries[2];
//        $ylrs[] = $l;
//        $ylrs[] = $r;
//    }
//    $query_alls[] = $queries;
//}
////$ys = array_map(fn($y) => $y - 1, $ys);
//
//// 座標圧縮
//$a_uniques = array_unique($as);
//
//$aylrs = array_merge($as, $ylrs);
//$aylry_uniques = array_unique($aylrs);
//sort($aylry_uniques);
//$aylry_unique_ranks  = array_flip($aylry_uniques);
//$aylr_unique_num = count($aylry_unique_ranks);
//
//// $bit
//$bit = new BinaryIndexedTree($aylr_unique_num);
//foreach($a_uniques as $a_unique) {
//    $aylr_rank = $aylry_unique_ranks[$a_unique];
//    $bit->update($aylr_rank, 1);
//}
//
//print_r($aylry_unique_ranks);
//print_r($bit->getTrees());
//
//for($i = 0; $i < $q; $i++) {
//    $queries = $query_alls[$i];
//
//    if($queries[0] === 1) {
//        $x = $queries[1];
//        $y = $queries[2];
//
//        $a = $as[$x - 1];
//
//        $aylr_unique_rank = $aylry_unique_ranks[$a];
//        $bit->update($aylr_unique_rank, -1);
//        $aylr_unique_rank = $aylry_unique_ranks[$y];
//        $bit->update($aylr_unique_rank, 1);
////        echo $x, ':', $y . PHP_EOL;
//
//    } else {
//        $l = $queries[1];
//        $r = $queries[2];
//        $aylr_unique_rank = $aylry_unique_ranks[$l];
//        $index_pre = getIndexPre($bit, $aylr_unique_rank);
//        $aylr_unique_rank = $aylry_unique_ranks[$r];
//        $index_next = getIndexNext($bit, $aylr_unique_rank, count($as));
//        echo $l, ':', $r . PHP_EOL;
//        $pre_sum = $bit->query($index_pre);
//        $next_sum = $bit->query($index_next);
//        $hoge = '';
//
//    }
//
//}
//
//print_r($bit->getTrees());/**
// *
//* $index以下の前の$index
//* @param BinaryIndexedTree $bit
//* @param int $index
//* @return int
//*/
//function getIndexPre(BinaryIndexedTree $bit, int $index): int {
//     $sum = $bit->query($index - 1); // 未満の場合
////    $sum = $bit->query($index); // 以下の場合
//    if($sum <= 0) {
//        return -1;
//    }
//    return $bit->lowerBoundByPrefixSum($sum);
//}
//
///**
//* $index以上の次の$index
//* @param BinaryIndexedTree $bit
//* @param int $index
//* @param int $exist_number 今までに存在する数(挿入された数)
//* @return int
//*/
//function getIndexNext(BinaryIndexedTree $bit, int $index, int $exist_number): int {
////     $sum = $bit->query($index); // より大きい場合
//    $sum = $bit->query($index - 1); // 以上の場合
//    if($sum >= $exist_number) {
//        return -1;
//    }
//    return $bit->lowerBoundByPrefixSum($sum + 1);
//}
//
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
//
//    /**
//     * @return array
//     */
//    public function getTrees(): array {
//        return $this->_trees;
//    }
//}

// TODO count用とsum用でBIT/セグ木を分ける必要がある(又は内部的に2本の改変)
//   座圧の必要なし・ユニークにした場合、$asの個数がずれるため省略
//     getIndexPre/Nextは使用しなくてもok(模範解答はセグ木で実装している)
//   phpのセグ木の場合、再帰ではないversionを使用する(2/3程度の時間)



