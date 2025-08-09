<?php

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$dists = [];
for($i = 0; $i < strlen($s); ++$i) {
    $dists[$s[$i]] ??= [];
    $dists[$s[$i]][] = $i;
}

foreach ($dists as $char => $key_poss) {
    $cums = [];
    foreach ($key_poss as $key => $pos) {
        // cums
        // array_sum
    }
}





















// TODO 最初にやった方法も抑える






$dists = [];
for($i = 0; $i < strlen($s); $i++) {
	$dists[$s[$i]] ??= [];
	$dists[$s[$i]][] = $i;
}

$ans = 0;
foreach ($dists as $char => $positions) {
	$char_ans = 0;
	$num_start = 0;
	// 一番左からの個数
	foreach($positions as $key => $position) {
		if($key === 0) {
			$position_start = $position;
		} else {
			$num_start += $position - $position_start - 1;
		}
	}
	$char_ans += $num_start;

	// 左から2番目以降
	$position_num = count($positions) - 1;
	$position_prev = $position_start;
	foreach($positions as $key => $position) {
		if($key === 0) {
			continue;
		} else {
			$position_num--;
			if($position_num === 0) {
				break;
			}
			$tmp = $position - $position_prev - 1;
			$tmp2 = ($position - $position_prev) * $position_num;
			$num_start -= $tmp + $tmp2;
			$char_ans += $num_start;
			$position_prev = $position;
		}
	}

	$ans += $char_ans;
}

echo $ans . PHP_EOL;
