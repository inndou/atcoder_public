<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $k] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

sort($as);

if($n - $k - 1 === 0) {
    echo 0 . PHP_EOL;
    exit;
}

$queue = new SplPriorityQueue();
for($i = 0; $i < $n - $k - 1; $i++){
    $queue->insert($as[$i], -$as[$i]);
}


$ans = PHP_INT_MAX;
for($i = 0; $i <= $k; $i++){
    $ans = min($ans, $as[$i + $n - $k - 1] - $queue->top());
    [$dummy, $priority] = $queue->extract();
    $queue->insert($as[$i + $n - $k - 1], -$as[$i + $n - $k - 1]);
}
echo $ans . PHP_EOL;


////TODO この実装でもokに見えるので、出来なかった理由をサンプルから調査する
//
//sort($as, SORT_NUMERIC);
//
//$diffs = [];
//for($i = 1; $i < $n; $i++) {
//	$diffs[] = abs($as[$i] - $as[$i - 1]);
//}
//
//$count = 0;
//$start = 0;
//$end = count($diffs) - 1;
//while($count < $k) {
//	$start_a = $diffs[$start];
//	$end_a = $diffs[$end];
//	if($start_a > $end_a) {
//		$start++;
//	} else {
//		$end--;
//	}
//	$count++;
//}
//
//
//$ans = abs($as[$start] - $as[$end + 1]);
//echo $ans . PHP_EOL;
//
//
