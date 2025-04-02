<?php


$n = intval(trim(fgets(STDIN)));
$s = trim(fgets(STDIN));

// 配列 a を作成
$a = array();
for ($i = 0; $i < $n; $i++) {
	$a[$i] = ($i + 1) * intval($s[$i]);
}

// 累積和を計算
for ($i = 1; $i < $n; $i++) {
	$a[$i] += $a[$i - 1];
}

$i = 0;
$c = 0;
$ans = array();

while ($i < $n || $c > 0) {
	if ($i < $n) {
		$c += $a[$n - 1 - $i];
	}
	$ans[] = $c % 10;
	$c = intdiv($c, 10);
	$i += 1;
}

// 答えを逆順にして出力
$ans = array_reverse($ans);
echo implode('', $ans), PHP_EOL;


//[$n] = fscanf(STDIN, "%d");
//[$s] = fscanf(STDIN, "%s");
////[$n, $m] = fscanf(STDIN, "%d %d");
////$as = explode(' ', trim(fgets(STDIN)));
////$as = [];
////while ($stdin = trim(fgets(STDIN))) {
////	$as[] = explode(' ', $stdin);
////}
//
//// DP
//
//$ans = 0;
//$dp[0] = 1;
//$pow[0] = 1;
//for($i = 1; $i < $n; $i++) {
//	$pow[$i] = gmp_mul(10, $pow[$i - 1]);
//	$dp[$i] = gmp_add($pow[$i], $dp[$i - 1]);
////	$dp[$i] = gmp_add(gmp_pow(10, $i), $dp[$i - 1]);
//}
//
//for($i = 0; $i < $n; $i++){
//	$char = $s[$i];
//	$mul = $i + 1;
//	$ans = gmp_add(gmp_mul(gmp_mul($dp[$n - $i - 1], gmp_intval($char)), $mul), $ans);
//}
//
//echo gmp_strval($ans) . PHP_EOL;