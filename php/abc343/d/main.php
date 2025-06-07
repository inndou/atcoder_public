<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $t] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));

$a_scores = array_fill(0, $n, 0);
$score_counts = [
    0 => $n
];

for ($i = 0; $i < $t; $i++) {
    [$a, $b] = array_map('intval', explode(' ', trim(fgets(STDIN))));
    $a--;
    $score_pre = $a_scores[$a];
    $a_scores[$a] += $b;
    $score_cor = $a_scores[$a];
    $score_counts[$score_cor] ??= 0;
    $score_counts[$score_cor] ++;

    $score_counts[$score_pre] --;
    if($score_counts[$score_pre] <= 0) {
        unset($score_counts[$score_pre]);
    }

    echo count($score_counts) . PHP_EOL;
}


//$a_scores = array_fill(0, $n, 0);
//$dists = [0 => $n];
//$count = 0;
//for ($i = 0; $i < $t; $i++) {
//	$stdin = trim(fgets(STDIN));
//	[$a, $b] = explode(' ', $stdin);
//	$score_prev = $a_scores[$a - 1];
//	$a_scores[$a - 1] += $b;
//	$score_cur = $a_scores[$a - 1];
//
//	// 前の値
//	$dists[$score_prev]--;
//	if($dists[$score_prev] === 0) {
//		unset($dists[$score_prev]);
//	}
//
//	// 今回の値
//	$dists[$score_cur] = $dists[$score_cur] ?? 0;
//	$dists[$score_cur]++;
//
//	echo count($dists) . PHP_EOL;
//}
//
//
