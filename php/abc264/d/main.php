<?php

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$sample = "atcoder";

echo minSwapsToConvert($s, $sample) . PHP_EOL;

class BIT
{
	private int $_n;
	private array $_trees;

	public function __construct($n) {
		$this->_n = $n;
		$this->_trees = array_fill(0, $n + 1, 0);
	}

	// メソッド: BITの特定の位置に値を追加する
	// インデックスと追加する値を受け取り、BITのツリーを更新
	public function update($index, $value) {
		// 配列の範囲を超えないように、インデックスを調整しながら値を加算
		while ($index <= $this->_n) {
			// 指定されたインデックスに値を加算
			$this->_trees[$index] += $value;
			// 次の更新位置を計算 (BITの特性を利用してインデックスを進める)
			$index += $index & -$index;
		}
	}

	// 1から指定されたインデックスまでの累積和を計算して返す
	/*
	 * $indexまでの累積和
	 */
	public function prefixSum($index) {
		$cumsum = 0;
		// インデックスが0になるまでループを回して累積和を計算
		while ($index > 0) {
			$cumsum += $this->_trees[$index];
			// 前のインデックスに移動(マイナスのbit)
			$index -= $index & -$index;
		}
		// 計算した累積和を返す
		return $cumsum;
	}

	// メソッド: 指定された範囲の合計を計算する
	// leftからrightまでの範囲の累積和を計算して返す
	public function rangeSum($left, $right) {
		// rightまでの累積和からleft-1までの累積和を引くことで範囲の合計を求める
		return $this->prefixSum($right) - $this->prefixSum($left - 1);
	}
}
function countInversions($arr) {
	$n = count($arr);
	$bit = new BIT($n);

	$inv_count = 0;
	for ($i = $n - 1; $i >= 0; $i--) {
		$inv_count += $bit->prefixSum($arr[$i] - 1);
		$bit->update($arr[$i], 1);
	}

	return $inv_count;
}

// $$sample と $ssのインテックスの紐づけの作成
function minSwapsToConvert($source, $target) {
	$n = strlen($source);

	$sourceArr = str_split($source);
	$targetArr = str_split($target);

	// 文字列の位置を変換する
	$posMap = [];
	foreach ($targetArr as $i => $char) {
		$posMap[$char][] = $i + 1;
	}

	$converted = [];
	foreach ($sourceArr as $char) {
		$converted[] = array_shift($posMap[$char]);
	}

	// 転倒数を計算する
	return countInversions($converted);
}


























//$ss = str_split($s);
//$ss = array_flip($ss);
//
//// バブルソート
//$sample = 'atcoder';
//$array = [];
//for($i = 0; $i < count($ss); $i++) {
//	$pos = $ss[$sample[$i]];
//
//	$array[$pos] = $i;
//}
//
//ksort($array);
//
//$ans = 0;
//for($i = 0; $i < count($array) - 1; $i++) {
//	for($j = $i + 1; $j < count($array); $j++) {
//		if($array[$i] > $array[$j]) {
//			[$array[$i], $array[$j]] = [$array[$j], $array[$i]];
//			$ans++;
//		}
//	}
//}
//
//echo $ans . PHP_EOL;



