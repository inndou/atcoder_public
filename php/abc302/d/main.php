<?php

[$n, $m, $d] = fscanf(STDIN, "%d %d %d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
$bs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


//$dp_as = array_keys(makeDp($n, $as)[$n]);
$dp_as = $as;
sort($dp_as);
//$dp_bs = array_keys(makeDp($m, $bs)[$m]);
$dp_bs = $bs;
$dp_bs[-1] = PHP_INT_MIN;
array_push($dp_bs, PHP_INT_MAX);
sort($dp_bs);
$dp_bs_length = count($dp_bs);

$ans = PHP_INT_MIN;
for($i = 0; $i < count($dp_as); $i++) {
	$dp_a = $dp_as[$i];

	// 二分探索
	$ok = -1;
	$ng = $dp_bs_length;
	while ($ng - $ok > 1) {
		$mid = intdiv($ok + $ng, 2);
		if($dp_bs[$mid] <= $dp_a) {
			$ok = $mid;
		} else {
			$ng = $mid;
		}
	}

	if($ok !== $dp_bs_length) {
		$dp_b_upper = $dp_bs[$ok + 1];
		if(abs($dp_b_upper - $dp_a) <= $d) {
			$ans = max($dp_b_upper + $dp_a, $ans);
		}
	}
	if($ok !== 0) {
		$dp_b_lower = $dp_bs[$ok];
		if(abs($dp_b_lower - $dp_a) <= $d) {
			$ans = max($dp_b_lower + $dp_a, $ans);
		}
	}
}

if($ans === PHP_INT_MIN || $ans === PHP_INT_MAX) {
	echo '-1' . PHP_EOL;
} else {
	echo $ans . PHP_EOL;
}




function makeDp(int $n, array $as): array {
	$dp = array_fill(0, $n, []);
	$dp[0][0] = true;
	for($i = 1; $i < $n + 1; $i++) {
		$value_cur = $as[$i - 1];
		foreach ($dp[$i - 1] as $value_prev => $bool) {
			// 追加あり
			$dp[$i][$value_cur + $value_prev] = true;

			// 追加なし
			$dp[$i][$value_prev] = true;
		}
	}
	return $dp;
}

