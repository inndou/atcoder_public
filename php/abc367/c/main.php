<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $k] = fscanf(STDIN, "%d %d");
$rs = array_map('intval', explode(' ', trim(fgets(STDIN))));



function calc($depth, $str, $max) {
	global $n, $to, $rs;

	// 再起完了条件
	if($depth === $n) {
		if($max % $to === 0) {
			echo ltrim($str, ' ') . PHP_EOL;
		}
		return;
	}

	$i_max = $rs[$depth];
	for ($i = 1; $i <= $i_max; $i++) {
		calcPosCnt($depth + 1, $str . ' ' . $i, $max + $i);
	}
}

calcPosCnt(0, '', 0);
