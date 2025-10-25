<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
$bs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$bit = new BinaryIndexedTree($n);
$a_pre = $as[0];
$bit->update(0, $as[0]);
for($i = 1; $i < $n; $i++) {
    $a_cur = $as[$i];
    $add = $a_cur - $a_pre;
    $bit->update($i, $add);
    $a_pre = $a_cur;
}
//echo $bit->sum(0) . PHP_EOL;
//echo $bit->sum(1) . PHP_EOL;
//echo $bit->sum(2) . PHP_EOL;
//echo $bit->sum(3) . PHP_EOL;
//echo $bit->sum(4) . PHP_EOL;
//echo PHP_EOL;
for($i = 0; $i < $m; $i++) {
    $b_pos = $bs[$i];
    // $b_cur を全部取得
    $x = $bit->query($b_pos);

    // $b_cur を0に変更
    if($b_pos === $n - 1) {
        $bit->update($b_pos, -$x);
    } else {
        $bit->update($b_pos, -$x);
        $bit->update($b_pos + 1, $x);
    }

//    echo $bit->sum(0) . PHP_EOL;
//    echo $bit->sum(1) . PHP_EOL;
//    echo $bit->sum(2) . PHP_EOL;
//    echo $bit->sum(3) . PHP_EOL;
//    echo $bit->sum(4) . PHP_EOL;
//    echo PHP_EOL;

    // 周回
//    if($x % $n === 0) {
//        $round = intdiv($x, $n) - 1;
//    } else {
        $round = intdiv($x, $n);
//    }
    if ($round > 0) {
        $bit->update(0, $round);
    }

    // 残り
    $start_pos = ($b_pos + 1) % $n;
    $end_pos = ($x + $b_pos + 1) % $n;
    if($start_pos < $end_pos) {
        $bit->update($start_pos, 1);
        $bit->update($end_pos, -1);
    } else if($start_pos === $end_pos) {
    } else {
        $bit->update(0, 1);
        $bit->update($end_pos, -1);

        $bit->update($start_pos, 1);
    }

//    echo "{$b_pos}:{$x} - {$start_pos} - {$end_pos}" . PHP_EOL;
//    echo $bit->sum(0) . PHP_EOL;
//    echo $bit->sum(1) . PHP_EOL;
//    echo $bit->sum(2) . PHP_EOL;
//    echo $bit->sum(3) . PHP_EOL;
//    echo $bit->sum(4) . PHP_EOL;
//    echo PHP_EOL;
//    exit;
}

$anss = [];
for($i = 0; $i < $n; $i++) {
    $anss[] = $bit->query($i);
}
echo implode(' ', $anss) . PHP_EOL;
















class BinaryIndexedTree {
    private int $_n;
    private array $_trees;

    public function __construct(int $n) {
        $this->_n = $n;
        // 1-indexed
        $this->_trees = array_fill(1, $n, 0);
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
     * bisect_leftと同じインデックス
     * @param int $value
     * @return int
     */
    public function lowerBound(int $value): int {
        $i = 1;
        // $n以下の最小の2 ** 〇
        while ($i * 2 <= $this->_n) {
            $i *= 2;
        }

        // 二分探索
        $index_pre = 0;
        for ($step = $i; $step > 0; $step = intdiv($step, 2)) {
            $index_cur = $index_pre + $step;
            if ($index_cur <= $this->_n && $this->_trees[$index_cur] < $value) { // 値が最小値を超えた場合、スキップ(さらに1/2の探索となる)
                $value -= $this->_trees[$index_cur];
                $index_pre = $index_cur;
            }
        }
        return $index_pre;
    }
}



// TODO 20250926 考察 bidにimos法で東郎くして、区間和で取得
// TODO 周回 + 残り2パターン


