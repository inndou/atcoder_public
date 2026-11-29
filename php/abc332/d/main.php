<?php
[$h, $w] = fscanf(STDIN, "%d %d");
$map_as = [];
for($i = 0; $i < $h; $i++){
	$map_as[] = explode(' ', trim(fgets(STDIN)));
}
$map_bs = [];
for($j = 0; $j < $h; $j++){
	$map_bs[] = explode(' ', trim(fgets(STDIN)));
}


$height = implode('', range(0, $h - 1));
$h_keys = generateAllPermutationStrs($height);
$width = implode('', range(0, $w - 1));
$w_keys = generateAllPermutationStrs($width);

$ans_min = PHP_INT_MAX;
foreach($h_keys as $h_key_values){
    foreach($w_keys as $w_key_values){
        for($i = 0; $i < $h; $i++){
            for($j = 0; $j < $w; $j++){
                $h_key = $h_key_values[$i];
                $w_key = $w_key_values[$j];

                if($map_as[$h_key][$w_key] !== $map_bs[$i][$j]) {
                    continue 3;
                }

            }
        }

        $ans = 0;
        $bit = new BinaryIndexedTree($h);
        for($i = 0; $i < $h; $i++){
            $value = $bit->query($h_key_values[$i]);
            $ans += $i - $value;
            $bit->update($h_key_values[$i], 1);
        }

        $bit = new BinaryIndexedTree($w);
        for($i = 0; $i < $w; $i++){
            $value = $bit->query($w_key_values[$i]);
            $ans += $i - $value;
            $bit->update($w_key_values[$i], 1);
        }
        $ans_min = min($ans_min, $ans);
    }
}

if($ans_min === PHP_INT_MAX) {
    echo -1 . PHP_EOL;
} else {
    echo $ans_min . PHP_EOL;
}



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



function generateAllPermutations(string $text): array {

    $text_length = strlen($text);

    // 再起完了条件
    if ($text_length <= 1) {
        return [$text];
    }

    $permutations = [];
    for ($i = 0; $i < $text_length; $i++) {
        $char = $text[$i]; // 1文字選択
        $remain_char = substr($text, 0, $i) . substr($text, $i + 1); // 残りの文字列

        $all_permutations = generateAllPermutationStrs($remain_char);
        foreach ($all_permutations as $permutation) {
            $permutations[] = $char . $permutation;
        }
    }

    return $permutations;
}




//// map_bsの幅優先探索
//$queue = new SplQueue();
//$dists = []; // TODO
//
//// 初期値
//$queue->enqueue($map_bs);
//$dists[serialize($map_bs)] = 0;
//
//$hoge = pow(5, 5);
//
//while ($queue->isEmpty() === false) {
//	$maps = $queue->dequeue();
//	$dist = $dists[serialize($maps)];
//
//	// 完了条件
//	if (serialize($map_as) === serialize($maps)) {
//		echo $dist . PHP_EOL;
//		exit;
//	}
//
//	// 上下の入れ替え
//	for ($i = 0; $i < $h - 1; $i++) {
//		$map_tmps = $maps;
//		$map_tmps[$i] = $maps[$i + 1];
//		$map_tmps[$i + 1] = $maps[$i];
//
//		if(isset($dists[serialize($map_tmps)]) === true && $dists[serialize($map_tmps)] !== 0) {
//			continue;
//		}
//		$queue->enqueue($map_tmps);
//		$dists[serialize($map_tmps)] = $dist + 1;
//	}
//
//	// 左右の入れ替え
//	for ($i = 0; $i < $w - 1; $i++) {
//		$map_tmps = $maps;
//
//		foreach ($map_tmps as $key => $map_tmp) {
//			$map_tmp_tmp = $map_tmp[$i];
//			$map_tmp[$i] = $map_tmp[$i + 1];
//			$map_tmp[$i + 1] = $map_tmp_tmp;
//			$map_tmps[$key] = $map_tmp;
//		}
//		if(isset($dists[serialize($map_tmps)]) === true && $dists[serialize($map_tmps)] !== 0) {
//			continue;
//		}
//
//		$queue->enqueue($map_tmps);
//		$dists[serialize($map_tmps)] = $dist + 1;
//	}
//}
//
//echo '-1' . PHP_EOL;
//
//
//

// TODO 20250904 bitによる転倒数が未熟
// TODO 最初は幅優先探索で処理している。アイデアも素晴らしいと思う


