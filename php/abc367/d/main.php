<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$dists[0] = 0;
for($i = 0; $i < $n; $i++) {
	$dists[$i + 1] = $dists[$i] + $as[$i];
}

$remainders = [];
for($i = 0; $i < $n; $i++) {
	$remainders[$i] = $dists[$i + 1] % $m;
}

$remainder_counts = [];
for($i = 0; $i < $n; $i++) {
	$remainder_counts[$remainders[$i]] = $remainder_counts[$remainders[$i]] ?? 0;
	$remainder_counts[$remainders[$i]]++;
}

// 算出
$ans = 0;
for($i = 0; $i < $n; $i++) {
	$self_remainder = $remainders[$i];
	$hoge = $m - $self_remainder;
	$ans += $remainder_counts[$hoge] ?? 0;
}

echo $ans . PHP_EOL;


