<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $q] = fscanf(STDIN, "%d %d");
[$s] = fscanf(STDIN, "%s");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$ans = substr_count($s, 'ABC');

while ($query = trim(fgets(STDIN))) {
	$queries = explode(' ', $query);
	[$x, $c] = $queries;

	$start = $x - 3;
	if($start >= 0) {
		$replace_offset = 2;
	} else if($start == -1) {
		$start = 0;
		$replace_offset = 1;
	} else if($start == -2) {
		$start = 0;
		$replace_offset = 0;
	}
	$end = $x + 2;
	if($end >= $n) {
		$end = $n;
	}
	$length = $end - $start;


	$near_char = substr($s, $start, $length);
	// 変化前
	$near_char_num_pre = substr_count($near_char, 'ABC');

	$near_char = substr_replace($near_char, $c, $replace_offset, 1);

	// 変化後
	$near_char_num_cur = substr_count($near_char, 'ABC');

	$ans += $near_char_num_cur - $near_char_num_pre;

	$s = substr_replace($s, $near_char, $start, $length);

	echo $ans . PHP_EOL;
}

