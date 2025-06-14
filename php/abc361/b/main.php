<?php


[$x] = fscanf(STDIN, "%d");
//[$a, $b, $d] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}






////[$n] = fscanf(STDIN, "%d");
////[$n, $m] = fscanf(STDIN, "%d %d");
////$as = explode(' ', trim(fgets(STDIN)));
////$as = [];
////while ($stdin = trim(fgets(STDIN))) {
////	$as[] = explode(' ', $stdin);
////}
//
//[$a, $b, $c, $d, $ry, $rz] = fscanf(STDIN, "%d %d %d %d %d %d");
//[$g, $h, $i, $j, $k, $l] = fscanf(STDIN, "%d %d %d %d %d %d");
//
//
//// 交差なし
//if (
//	(max($a, $d) <= min($g, $j) || min($a, $d) >= max($g, $j))
//	|| (max($b, $ry) <= min($h, $k) || min($b, $ry) >= max($h, $k))
//	|| (max($c, $rz) <= min($i, $l) || min($c, $rz) >= max($i, $l))
//) {
//	echo 'No' . PHP_EOL;
//	exit;
//}
//echo 'Yes' . PHP_EOL;
//
//
////// 原点の変更 // TODO 追加
////$tmps = [
////sqrt($a ** 2 + $b ** 2 + $c ** 2),
////sqrt($d ** 2 + $b ** 2 + $c ** 2),
////sqrt($a ** 2 + $e ** 2 + $c ** 2),
////sqrt($a ** 2 + $b ** 2 + $f ** 2),
////sqrt($d ** 2 + $e ** 2 + $f ** 2),
////sqrt($a ** 2 + $e ** 2 + $f ** 2),
////sqrt($d ** 2 + $b ** 2 + $f ** 2),
////sqrt($d ** 2 + $e ** 2 + $c ** 2),
////];
////$min_key = array_search(min($tmps), $tmps);
////if($min_key === 0) {
////	// 何もしない
////} elseif($min_key === 1) {
////	[$d, $a] = [$a, $d];
////} elseif($min_key === 2) {
////	[$e, $b] = [$b, $e];
////} elseif($min_key === 3) {
////	[$f, $c] = [$c, $f];
////} elseif($min_key === 4) {
////	[$a, $b, $c, $d, $e, $f] = [$d, $e, $f, $a, $b, $c];
////} elseif($min_key === 5) {
////	[$a, $b, $c, $d, $e, $f] = [$a, $e, $f, $d, $b, $c];
////} elseif($min_key === 6) {
////	[$a, $b, $c, $d, $e, $f] = [$d, $b, $f, $a, $e, $c];
////} elseif($min_key === 7) {
////	[$a, $b, $c, $d, $e, $f] = [$d, $e, $c, $a, $b, $f];
////}
////
////$d -= $a;
////$e -= $b;
////$f -= $c;
////$g -= $a;
////$h -= $b;
////$i -= $c;
////$j -= $a;
////$k -= $b;
////$l -= $c;
////
////
////if(
////	(
////		(($g <= $d && $h <= $e && $i < $f) || ($g <= $d && $h < $e && $i <= $f) || ($g < $d && $h <= $e && $i <= $f))
////		&& ((0 <= $g && 0 <= $h && 0 < $i) || (0 <= $g && 0 < $h && 0 <= $i) || (0 < $g && 0 <= $h && 0 <= $i)))
////	|| (
////		(($j <= $d && $k <= $e && $l < $f) || ($j <= $d && $k < $e && $l <= $f) || ($j < $d && $k <= $e && $l <= $f))
////		&& ((0 <= $j && 0 <= $k && 0 < $l) || (0 <= $j && 0 < $k && 0 <= $l) || (0 < $j && 0 <= $k && 0 <= $l)))
////) {
////	echo "Yes" . PHP_EOL;
////} else {
////	echo "No" . PHP_EOL;
////}
////
////
////
////
////
////
//////// 原点との距離
//////
//////
//////$a1 = sqrt($d ** 2 + $e ** 2 + $f ** 2);
//////$a2 = sqrt($g ** 2 + $h ** 2 + $i ** 2);
//////$a3 = sqrt($j ** 2 + $k ** 2 + $l ** 2);
//////
//////
//////
//////if($a2 < $a1 || $a3 < $a1) {
//////	echo "Yes" . PHP_EOL;
//////} else {
//////	echo "No" . PHP_EOL;
//////}