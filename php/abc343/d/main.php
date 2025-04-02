<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $t] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));

$a_scores = array_fill(0, $n, 0);
$dists = [0 => $n];
$count = 0;
for ($i = 0; $i < $t; $i++) {
	$stdin = trim(fgets(STDIN));
	[$a, $b] = explode(' ', $stdin);
	$score_prev = $a_scores[$a - 1];
	$a_scores[$a - 1] += $b;
	$score_cur = $a_scores[$a - 1];

	// 前の値
	$dists[$score_prev]--;
	if($dists[$score_prev] === 0) {
		unset($dists[$score_prev]);
	}

	// 今回の値
	$dists[$score_cur] = $dists[$score_cur] ?? 0;
	$dists[$score_cur]++;

	echo count($dists) . PHP_EOL;
}


