<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$ab_pairs = [];
for($a = 1; $a < $n; $a++) {
	for($b = 1; $b < $n / $a; $b++) {
		// 最大値は少数でもok
		$ab_pairs[$a * $b] ??= 0;
		$ab_pairs[$a * $b] = $ab_pairs[$a * $b] + 1;
	}
}
$cd_pairs = [];
for($c = 1; $c < $n; $c++) {
	for($d = 1; $d < $n / $c; $d++) {
		// 最大値は少数でもok
		$cd_pairs[$c * $d] ??= 0;
		$cd_pairs[$c * $d] = $cd_pairs[$c * $d] + 1;
	}
}

$ans = 0;
foreach($ab_pairs as $key => $ab_pair) {
	$ans += $ab_pair * ($cd_pairs[$n - $key] ?? 0);
}

echo $ans . PHP_EOL;

