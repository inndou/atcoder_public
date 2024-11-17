<?php

[$n] = fscanf(STDIN, "%d");
[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

// DP

$ans = 0;
$dp[0] = 1;
for($i = 1; $i < $n; $i++) {
	$dp[$i] = gmp_add(gmp_pow(10, $i), $dp[$i - 1]);
}

for($i = 0; $i < $n; $i++){
	$char = $s[$i];
	$mul = $i + 1;
	$ans = gmp_add(gmp_mul(gmp_mul($dp[$n - $i - 1], gmp_intval($char)), $mul), $ans);
}

echo gmp_strval($ans) . PHP_EOL;