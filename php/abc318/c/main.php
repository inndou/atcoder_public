<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $d, $p] = fscanf(STDIN, "%d %d %d");
$fs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

rsort($fs, SORT_NUMERIC);

$ans = 0;
$ans_count = 0;
$tour_count = 0;
$sum = 0;
foreach($fs as $key => $f) {
	if($tour_count >= $d) {
		if($sum > $p) {
			$ans += $p;
			$ans_count += $d;
			$tour_count= 0;
			$sum = 0;
		} else {
			break;
		}
	}
	$sum += $f;
	$tour_count++;
}

if($sum > $p) {
	$ans += $p;
	$ans_count += $d;
	$tour_count= 0;
	$sum = 0;
}

for ($i = $ans_count; $i < $n; $i++) {
	$ans += $fs[$i];
}

echo $ans . PHP_EOL;
