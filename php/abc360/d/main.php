<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $t] = fscanf(STDIN, "%d %d");
[$s] = fscanf(STDIN, "%s");
$start_xs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$end_xs = []; // TODO
for($i = 0; $i < $n; $i++) {
    if($s[$i] === '0') {
        $end_xs[] = $start_xs[$i] - $t - 0.1;
    } else {
        $end_xs[] = $start_xs[$i] + $t + 0.1;
    }
}

asort($start_xs);
asort($end_xs);

$start_poss = array_keys($start_xs);
$end_poss = array_keys($end_xs);

$start_end_poss = [];
for($i = 0; $i < $n; $i++) {
    $start_end_poss[$start_poss[$i]] = $end_poss[$i];
}

ksort($start_end_poss);

$bit = new BinaryIndexedTree($n);
$ans = 0;
for($start_pos = 0; $start_pos < $n; $start_pos++) {
    $end_pos = $start_end_poss[$start_pos];
    $sum = $bit->query($end_pos);
    $ans += $start_pos - $sum;
    $bit->update($end_pos, 1);
}
echo $ans . PHP_EOL;

//for($i = 0; $i < $n; $i++) {
//    $start_pos = $start_poss[$i];
//    $end_pos = $start_end_poss[$start_pos];
//    $sum = $bit->query($end_pos);
//    $ans += $start_pos - $sum;
//    $bit->update($end_pos, 1);
//}








//$end_poss = [];
//for($i = 0; $i < $n; $i++) {
//    $start_pos = $xs[$i];
//    if($s[$i] === '0') {
//        $end_pos = $start_pos - ($t + 0.1);
//    } else {
//        $end_pos = $start_pos + ($t + 0.1);
//    }
//    $end_poss[$i] = $end_pos;
//}
//
//asort($xs);
//$start_indexes = array_keys($xs);
//
//asort($end_poss);
//$end_indexes = array_keys($end_poss);
//$end_index_flips = array_flip($end_indexes);
//
//
//$bit = new BinaryIndexedTree($n);
//$ans = 0;
//foreach ($start_indexes as $start_index) {
//    $sum = $bit->query($start_index);
//    $ans += $bit->query($n - 1) - $bit->query($end_index_flips[$start_index]);
//    $bit->update($end_index_flips[$start_index], 1);
//}
//
//echo $ans . PHP_EOL;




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
}

// TODO 20251103 $start_pos と $end_posを同一個体で必ず対応させる

