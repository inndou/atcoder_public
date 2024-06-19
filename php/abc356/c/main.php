<?php

[$n, $m, $k] = fscanf(STDIN, "%d %d %d");

$cars = [];
while ($stdin = trim(fgets(STDIN))) {
	$stdins = explode(" ", $stdin);
	$c = array_shift($stdins);
	$r = array_pop($stdins);
	$as = array_values($stdins);

	$a = '';
	for($i = 1; $i <= $n; $i++) {
		if(in_array($i, $as) === true) {
			$a .= '1';
		} else {
			$a .= '0';
		}
	}

	$cars[] = [
		'c' => $c,
		'as' => $as,
		'a' => bindec($a),
		'r' => $r
	];
}

$key_max = 1 << $n;

$ans = 0;
for($i = 0; $i < $key_max; $i++){ // 正解のキーの全パターンのループ
	for($j = 0; $j < $m; $j++) { // 試行回数のループ
		$a = $cars[$j]['a'];
		$r = $cars[$j]['r'];

		if(substr_count(decbin($i & $a), '1') >= $k) { // 正解が必要数あり // TODO この部分が$kの数を表していない
			if($r !== 'o') {
				continue 2;
			}
		} else {
			if ($r !== 'x') {
				continue 2;
			}
		}
	}

	$ans++;
}

echo $ans . PHP_EOL;






//$maps = array_fill(0, $n, 0);
//
//$maps = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$maps[] = explode(' ', $stdin);
//}
//
//$possibles = array_fill(0, $n, 0);
//// まずは0のみを考える
//foreach ($maps as $map_values) {
//	$c = array_shift($map_values);
//	$r = array_pop($map_values);
//	$as = $map_values;
//	if($r === 'o') {
//		$tmp = range(0, $n - 1);
//		foreach ($as as $key => $a) {
//			unset($tmp[$a - 1]);
//		}
//
//		// 残ったものは可能性が0
//		foreach ($tmp as $tmp_value) {
//			if(isset($possibles[$tmp_value]) === true) {
//				unset($possibles[$tmp_value]);
//			}
//		}
//	}
//}
//
//
//// まずはxのみを考える
//$confirms = [];
//foreach ($maps as $map_values) {
//	$c = array_shift($map_values);
//	$r = array_pop($map_values);
//	$as = $map_values;
//	if($r === 'x') {
//		// あるものを除く
//		$dist_tmps = $possibles;
//		foreach ($as as $key => $a) {
//			if(isset($dist_tmps[$a - 1]) === true) {
//				unset($dist_tmps[$a - 1]);
//			}
//		}
//
//		if(count($dist_tmps) === 1) {
//			$confirm = key($dist_tmps);
//
//			$confirms[] = $confirm;
//			if(isset($possibles[$confirm]) === true) {
//				unset($possibles[$confirm]);
//			}
//		}
//	}
//}
//
//
//$confirm_count = count($confirms);
//$possible_count = count($possibles);
//
//if($possible_count < $k - $confirm_count) {
//	echo 0 . PHP_EOL;
//	exit;
//}
//$p_fact = gmp_fact($possible_count);
//$n_fact = gmp_fact($k - $confirm_count);
//$n_p_fact = gmp_fact($possible_count - ($k - $confirm_count));
//$ans = gmp_div($p_fact, gmp_mul($n_fact, $n_p_fact));
//
//echo $ans . PHP_EOL;
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//$hoge = '';
//
//
//
//
//
//
