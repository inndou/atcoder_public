<?php

[$n, $x] = fscanf(STDIN, "%d %d");

//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));

$as = [];
while ($stdin = trim(fgets(STDIN))) {
	$las = array_map('intval', explode(' ', $stdin));
	$l = $las[0];
	$as[] = array_slice($las, 1);
}

$ans = 0;
function calc($key, $a_prev) {
	global $dps, $n, $x_centers, $aware;

	//再帰完了条件
	if($key === $n) {
		if($a_prev === $x_centers) {
			$aware++;
		}
		return;
	}

	// ボールを追加あり
	foreach ($dps[$key] as $a_cur) {
		calcPosCnt($key + 1, $a_cur * $a_prev);
	}

//	// ボールを追加なし
//	calc($key + 1, $a_prev);
}

calcPosCnt(0, 1);
echo $ans . PHP_EOL;
