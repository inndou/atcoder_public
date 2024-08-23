<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $c] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

// -10 10 20 30 -20

function calc(array $as) {
	$as_cur = [];
	$plus_minus_pre = '';
	$count = 0;
	foreach($as as $a) {
		if($a > 0) {
			$plus_minus_cur = '+';
		} else {
			$plus_minus_cur = '-';
		}

		if($plus_minus_cur === $plus_minus_pre || $plus_minus_pre === '') {
		} else {
			$count++;
		}
		$as_cur[$count] ??= 0;
		$as_cur[$count] += $a;

		$plus_minus_pre = $plus_minus_cur;
	}

	return $as_cur;
}

$as_cur = calc($as);

$hoge = '';

