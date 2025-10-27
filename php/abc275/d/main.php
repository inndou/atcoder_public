<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

// dp
//$ans = 0;
//$dp = [];
//$dp[0] = 1;
//
//for($i = 1; $i <= $n; $i++) {
//	$dp[$i] = $dp[intdiv($i, 2)] + $dp[intdiv($i, 3)];
//	echo $dp[$i] . PHP_EOL;
//}

//var_dump($dp);

echo calcPosCnt($n) . PHP_EOL;


// 再帰
$dp = [];
function calc(int $i_prev): int {
	// 再帰完了条件
	if($i_prev === 0) {
		return 1;
	}

	$sum = 0;
	add($i_prev, 2, $sum);
	add($i_prev, 3, $sum);
	return $sum;
}

function add($i_prev, $div, &$sum) {
	global $dps;
	$i_cur = intdiv($i_prev ,$div);
	if(isset($dps[$i_cur]) === false) {
		$dps[$i_cur] = calcPosCnt($i_cur);
	}
	$sum += $dps[$i_cur];
}
