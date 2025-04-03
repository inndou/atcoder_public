<?php

//[$n] = fscanf(STDIN, "%d");
[$a, $b ,$w] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$w = $w * 1000;





$inf = PHP_INT_MAX; // 大きな数値としてPHP_INT_MAXを使用
$mi = $inf;
$ma = -1;

// 1からwまでの範囲でループします
for ($choose = 1; $choose <= $w; $choose++) {
	$L = $choose * $a;
	$R = $choose * $b;
	if ($L <= $w && $w <= $R) {
		$mi = min($mi, $choose);
		$ma = max($ma, $choose);
	}
}

// 結果を出力します
if ($mi == $inf) {
	echo "UNSATISFIABLE" . PHP_EOL;
} else {
	echo $mi . " " . $ma . PHP_EOL;
}










//if(intdiv($w, $a) === intdiv($w, $b)) {
//	echo 'UNSATISFIABLE' . PHP_EOL;
//} else {
//	if($w % $a === 0) {
//		$max = intdiv($w, $a);
//	} else {
//		$max = intdiv($w, $a) + 1;
//	}
//	if($w % $b === 0) {
//		$min = intdiv($w, $b);
//	} else {
//		$min = intdiv($w, $b) - 1;
//	}
//	echo "{$min} {$max}" . PHP_EOL;
//}
//
//
//
//$min = PHP_INT_MAX;
//$max = 0;
//for($i = 0; $i <= 1000; $i++) { // a
//	// b
//	if((($w * 1000) - ($i * $a)) >= 0 && (($w * 1000) - ($i * $a)) % $b === 0) { // 一致するbあり
//		$b_tmp = (($w * 1000) - ($i * $a)) / $b;
//		$min = min($min, $i + $b_tmp);
//		$max = max($max, $i + $b_tmp);
//	}
//}
//
//if($min === PHP_INT_MAX || $max === 0) {
//	echo 'UNSATISFIABLE' . PHP_EOL;
//} else {
//	echo "{$min} {$max}" . PHP_EOL;
//}

