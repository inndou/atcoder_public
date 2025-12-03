<?php

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$dist_lefts = array_fill(0, strlen($s) + 1, []);
for($i = 1; $i < strlen($s) + 1; ++$i) {
    $dist_lefts[$i] = $dist_lefts[$i - 1];
    $dist_lefts[$i][$s[$i - 1]] ??= 0;
    $dist_lefts[$i][$s[$i - 1]]++;
}
$dist_rights = array_fill(0, strlen($s) + 1, []);
for($i = strlen($s) - 1; $i >= 0; --$i) {
    $dist_rights[$i] = $dist_rights[$i + 1];
    $dist_rights[$i][$s[$i]] ??= 0;
    $dist_rights[$i][$s[$i]]++;
}

$ans = 0;
for($i = 0; $i < strlen($s); ++$i) {
    $char_lefts = $dist_lefts[$i];
    $char_rights = $dist_rights[$i + 1];

    foreach($char_lefts as $char_left => $num_left) {
        if(isset($char_rights[$char_left])) {
            $num_right = $char_rights[$char_left];
            $ans += $num_right * $num_left;
        }
    }
}
echo $ans . PHP_EOL;




















// TODO 最初にやった方法も抑える






$dist_lefts = [];
for($i = 0; $i < strlen($s); $i++) {
	$dist_lefts[$s[$i]] ??= [];
	$dist_lefts[$s[$i]][] = $i;
}

$ans = 0;
foreach ($dist_lefts as $char => $positions) {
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
