<?php

//// [$n] = fscanf(STDIN, "%d %d");
//[$r, $b] = fscanf(STDIN, "%d %d");
//[$x, $y] = fscanf(STDIN, "%d %d");
////$as = explode(' ', trim(fgets(STDIN)));
////$as = [];
////while ($stdin = trim(fgets(STDIN))) {
////	$as[] = explode(' ', $stdin);
////}


function check($X, $R, $B, $x, $y) {
	$r = $R - $X;
	$b = $B - $X;
	if ($r < 0 || $b < 0) {
		return false;
	}
	$num = intdiv($r, ($x - 1)) + intdiv($b, ($y - 1));
	return ($num >= $X);
}

$input = explode(" ", trim(fgets(STDIN)));
$R = intval($input[0]);
$B = intval($input[1]);

$input = explode(" ", trim(fgets(STDIN)));
$x = intval($input[0]);
$y = intval($input[1]);

$ok = 0;
$ng = 10**18 + 1;

while (abs($ok - $ng) > 1) {
	$mid = intdiv($ok + $ng, 2);
	if (check($mid, $R, $B, $x, $y)) {
		$ok = $mid;
	} else {
		$ng = $mid;
	}
}

echo $ok . "\n";








// 初回不正解
//$ok = -1;
//$ng = pow(10, 18) + 1;
//while (($ng - $ok) > 1) {
//	$mid = intdiv($ok + $ng, 2);
//	if (sub($mid, $r, $b) > -1) {
//		$ok = $mid;
//	} else {
//		$ng = $mid;
//	}
//}
//
//echo $ok . PHP_EOL;
//
//function sub($i, $r, $b) {
//	$ok = -1;
//	$ng = $i + 1;
//	while (($ng - $ok) > 1) {
//		$mid = intdiv($ok + $ng, 2);
//		if (hoge($mid, $r, $b)) {
//			$ok = $mid;
//		} else {
//			$ng = $mid;
//		}
//	}
//	return $ok;
//}
//
//
//
//function hoge($i, $r, $b) {
//	global $xi;
//	if((2 * $xi + $i) < $r) {
//		if ((-3 * $xi + 4 * $i) < $b) {
//			return true;
//		}
//	}
//	return false;
//}
