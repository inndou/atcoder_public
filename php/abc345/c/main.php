<?php


[$s] = fscanf(STDIN, "%s");












//
//$n = strlen($s);
//$ss = str_split($s);
//$maps = [];
//for($i = 0; $i < $n; $i++) {
//	if(isset($maps[$ss[$i]]) === true) {
//		$maps[$ss[$i]]++;
//	} else {
//		$maps[$ss[$i]] = 1;
//	}
//}
//
//$ans = $n * ($n - 1) / 2;
//$p = 0;
//foreach($maps as $char => $value) {
//	if($value > 1) $p = 1; // TODO 元の文字列になる1パターン
//	$ans -= $value * ($value - 1) / 2;
//}
//
//
//echo $ans + $p . PHP_EOL;
//
//
//
////$n = strlen($s);
////$ss = str_split($s);
////$maps = [];
////for($i = 0; $i < $n; $i++) {
////	for($j = $i; $j < $n; $j++) {
////		if($i === $j) continue;
////		$str = $ss; // TODO 問題
////		$str[$i] = $ss[$j];
////		$str[$j] = $ss[$i];
////		$maps[implode('', $str)] = true;
////	}
////}
////
////echo count($maps) . PHP_EOL;
//
