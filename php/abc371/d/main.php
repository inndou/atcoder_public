<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$xs = array_map('intval', explode(' ', trim(fgets(STDIN))));
$ps = array_map('intval', explode(' ', trim(fgets(STDIN))));
[$q] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

// 度数分布の作成
$dists = [];
$dists[0] = 0;
$i_pre = 0;
$x_revs = [];
$p_revs = [];
foreach($xs as $key => $x) {
	$x_revs[$x] = true;
	$p_revs[$x] = $ps[$key];
}
for($i = -100; $i <= 100; $i++) {
	if(isset($x_revs[$i])) {
		$dists[$i] = $dists[$i_pre] + $p_revs[$i];
		$i_pre = $i;
	} else {
		$dists[$i] = $dists[$i_pre];
	}
}

for($i = 0; $i < $q; $i++) {
	$lrs = array_map('intval', explode(' ', trim(fgets(STDIN))));
	[$l, $r] = $lrs;
	// クエリ
	if($l == $r) {
		if(isset($x_revs[$l])) {
			echo $ps[$l - 1] . PHP_EOL;
		} else {
			echo 0 . PHP_EOL;
		}
	} else {
		$ans = $dists[$r] - $dists[$l -1];
		echo $ans . PHP_EOL;
	}
}

