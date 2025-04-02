<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $k] = fscanf(STDIN, "%d %d");
$ps = explode(' ', trim(fgets(STDIN)));

$ps = array_map('intval', $ps);

//sort($ps, SORT_NUMERIC);

// 尺取り法
$ans = 0;
$sum = 0;
for($i = 0; $i < $n; $i++) {
	$sum += $ps[$i] * ($ps[$i] + 1) / 2 / $ps[$i] ;
	if($i >= $k) {
		$sum -= $ps[$i - $k] * ($ps[$i - $k] + 1) / 2 / $ps[$i - $k] ;
	}
	$ans = max($ans, $sum);
}
echo $ans . PHP_EOL;





//$ans = 0;
//for($i = $n - $k; $i < $n; $i++) {
//	$ans += $ps[$i] * ($ps[$i] + 1) / 2 / $ps[$i] ;
//}
//echo $ans . PHP_EOL;


