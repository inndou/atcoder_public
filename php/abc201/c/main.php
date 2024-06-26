<?php

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ss = str_split($s);

$o_num = substr_count($s, 'o');
$x_num = substr_count($s, 'x');
$question_num = substr_count($s, '?');


if($o_num > 4) {
	echo 0 . PHP_EOL;
	exit;
} else if($o_num == 3) {
	echo (
		36 + // 0
		$question_num * 24 // 1
		) . PHP_EOL;
} else if($o_num == 2) {
	echo (
		14 // 0
		+ $question_num * 36 // 1
		+ $question_num * ($question_num - 1) * 24 // 2
		) . PHP_EOL;
} else if($o_num == 1) {
	echo (
			1 // 0
			+ $question_num * 14 // 1
			+ $question_num * ($question_num - 1) * 36 // 2
			+ $question_num * ($question_num - 1) * ($question_num - 2) * 24 // 3
		) . PHP_EOL;
} else if($o_num == 0) {
	echo (
			$question_num // 0
			+ $question_num * ($question_num - 1) * 14 // 1
			+ $question_num * ($question_num - 1) * ($question_num - 2) * 36 // 2
			+ $question_num * ($question_num - 1) * ($question_num - 2) * ($question_num - 3) * 24 // 3
		) . PHP_EOL;
}
