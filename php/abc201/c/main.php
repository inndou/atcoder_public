<?php

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$in_nums = [];
$out_nums = [];
for($i = 0; $i < 10; $i++) {
	if($s[$i] === 'o') {
		$in_nums[] = $i;
	} else if($s[$i] === 'x') {
		$out_nums[] = $i;
	}
}

$ans = 0;
for($i = 0; $i < 10000; $i++) {
	$code = str_pad($i, 4, '0', STR_PAD_LEFT);
	$codes = str_split($code);

	// 今回の答え合わせ
	$can_open = true;
	$in_num_tmps = $in_nums;
	foreach($codes as $code_char) {
		if(in_array($code_char, $in_nums)) {
			unset($in_num_tmps[array_search($code_char, $in_nums)]);
		} else if(in_array($code_char, $out_nums)) {
			$can_open = false;
		}
	}
	if(count($in_num_tmps) > 0) {
		$can_open = false;
	}

	if($can_open === true) {
		$ans++;
	}
}

echo $ans . PHP_EOL;






//$ss = str_split($s);
//
//$o_num = substr_count($s, 'o');
//$x_num = substr_count($s, 'x');
//$question_num = substr_count($s, '?');
//
//
//if($o_num > 4) {
//	echo 0 . PHP_EOL;
//	exit;
//} else if($o_num == 3) {
//	echo (
//		36 + // 0
//		$question_num * 24 // 1
//		) . PHP_EOL;
//} else if($o_num == 2) {
//	echo (
//		14 // 0
//		+ $question_num * 36 // 1
//		+ $question_num * ($question_num - 1) * 24 // 2
//		) . PHP_EOL;
//} else if($o_num == 1) {
//	echo (
//			1 // 0
//			+ $question_num * 14 // 1
//			+ $question_num * ($question_num - 1) * 36 // 2
//			+ $question_num * ($question_num - 1) * ($question_num - 2) * 24 // 3
//		) . PHP_EOL;
//} else if($o_num == 0) {
//	echo (
//			$question_num // 0
//			+ $question_num * ($question_num - 1) * 14 // 1
//			+ $question_num * ($question_num - 1) * ($question_num - 2) * 36 // 2
//			+ $question_num * ($question_num - 1) * ($question_num - 2) * ($question_num - 3) * 24 // 3
//		) . PHP_EOL;
//}
