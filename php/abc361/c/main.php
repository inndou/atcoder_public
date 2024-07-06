<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $k] = fscanf(STDIN, "%d %d");
$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


sort($as, SORT_NUMERIC);

$diffs = [];
for($i = 1; $i < $n; $i++) {
	$diffs[] = abs($as[$i] - $as[$i - 1]);
}

$count = 0;
$start = 0;
$end = $n - 2;
while($count < $k) {
	$start_a = $diffs[$start];
	$end_a = $diffs[$end];
	if($start_a > $end_a) {
		$start++;
	} else {
		$end--;
	}
	$count++;
}


$ans = abs($as[$start] - $as[$end + 1]);
echo $ans . PHP_EOL;


