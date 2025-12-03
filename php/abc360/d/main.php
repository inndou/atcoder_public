<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $t] = fscanf(STDIN, "%d %d");
[$s] = fscanf(STDIN, "%s");
$xs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$end_poss = [];
for($i = 0; $i < $n; $i++) {
    $start_pos = $xs[$i];
    if($s[$i] === '0') {
        $end_pos = $start_pos - ($t + 0.1);
    } else {
        $end_pos = $start_pos + ($t + 0.1);
    }
    $end_poss[$i] = $end_pos;
}

asort($xs);
$start_indexes = array_keys($xs);

asort($end_poss);
$end_indexes = array_keys($end_poss);
$end_index_flips = array_flip($end_indexes);


$bit = new BinaryIndexedTree($n);
$ans = 0;
foreach ($start_indexes as $start_index) {
    $sum = $bit->query($start_index);
    $ans += $bit->query($n - 1) - $bit->query($end_index_flips[$start_index]);
    $bit->update($end_index_flips[$start_index], 1);
}

echo $ans . PHP_EOL;




class BinaryIndexedTree {
    private int $_n;
    private array $_trees;

    public function __construct(int $n) {
        $this->_n = $n;
        // 1-indexed
        $this->_trees = array_fill(1, $n + 1, 0);
    }

    /**
     * @see https://qiita.com/iorn121/items/d3c24c4d4b014531b782
     * @param int $pos
     * @param int $value
     * @return void
     */
    public function add(int $pos, int $value): void {
        // 次に更新すべきindexを計算
        // -$indexは、$indexをビット反転して +1(ex. 110 → 001 → 010, 1100 → 0011 → 0100)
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




//$ans = 0;
//for($i = 0; $i < $n; $i++) {
//    for($j = $i + 1; $j < $n; $j++) {
//        if($end_indexes[$i] > $end_indexes[$j]) {
//            [$end_indexes[$i], $end_indexes[$j]] = [$end_indexes[$j], $end_indexes[$i]];
//            $ans++;
//        }
//    }
//}
//echo $ans . PHP_EOL;


//$end_poss = [];
//for($i = 0; $i < $n; $i++) {
//    $direction = $s[$i];
//    if($direction == '1') {
//        $end_poss[$i] = $xs[$i] + $t + 0.01;
//    } else {
//        $end_poss[$i] = $xs[$i] - $t - 0.01;
//    }
//}
//
//$ans = 0;
//for($i = 0; $i < $n; $i++) {
//    for($j = $i + 1; $j < $n; $j++) {
//        if($end_poss[$j] < $end_poss[$i]) {
//            [$end_poss[$j], $end_poss[$i]] = [$end_poss[$i], $end_poss[$j]];
//            $ans++;
//        }
//    }
//}
//echo $ans . PHP_EOL;
