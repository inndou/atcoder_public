<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $q] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
$bks = [];
while ($stdin = trim(fgets(STDIN))) {
	$bks[] = explode(' ', $stdin);
}

sort($as);

$a_num_dists = [];
$count = 0;
for($i = 0; $i < count($as); $i++){
	$a_num_dists[$as[$i]] = $count;
	$count++;
}

foreach($bks as $bk) {
	[$b, $k] = $bk;

	// 二分探索で$aの隙間を探す
	$ok = -1;
	$ng = $n;
	while ($ng - $ok > 1) {
		$mid = intdiv($ok + $ng, 2);
		if (isset($as[$mid]) && $as[$mid] <= $b) {
			$ok = $mid;
		} else {
			$ng = $mid;
		}
	}


	// $bは$ok番目の$aの隙間に入る
	$b = $ok;
	// $bからみた距離による二分探索
	$ok = -pow(10, 10) - 1;
	$ng = pow(10, 10) + 1;
	while ($ng - $ok > 1) {
		$mid = intdiv($ok + $ng, 2);
		$dist = $a_num_dists[$b] + $mid;
		if ($dist < 0) {
			$ng = $mid;
		} else {
			$ok = $mid;
		}
	}


	// $bのnumを探す


}
$hoge = '';


