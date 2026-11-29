<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];

$abs = [];
for($i = 0; $i < $m; $i++) {
	$stdin = trim(fgets(STDIN));
	$tmp = explode(' ', $stdin);
	sort($tmp);
	$abs[] = $tmp;
}

usort($abs, function ($x, $y) {
	if($x[0] === $y[0]) {
		return $x[1] - $y[1];
	} else {
		return $x[0] - $y[0];
	}
});

$cds = [];
for($i = 0; $i < $m; $i++) {
	$stdin = trim(fgets(STDIN));
	$cds[] = explode(' ', $stdin);
}

if([1, 4] == ['1', 4] ) {
	$hoge = '';
}

if([[1, 2], [3, 4]] === [[1, 2], [3, '4']] ) {
	$hoge = '';
}

$permutations = generateAllPermutationStrs(implode('', range(1, $n)));

foreach($permutations as $permutation) {
	$cd_news = [];
	foreach($cds as $cd_values) {
		[$c, $d] = $cd_values;

		$c_new = $permutation[$c - 1];
		$d_new = $permutation[$d - 1];
		$tmp = [$c_new, $d_new];
		sort($tmp);
		$cd_news[] = $tmp;
	}

	usort($cd_news, function ($x, $y) {
		if($x[0] === $y[0]) {
			return $x[1] - $y[1];
		} else {
			return $x[0] - $y[0];
		}
	});

	if($abs == $cd_news) {
		echo 'Yes' . PHP_EOL;
		exit();
	}
}

echo 'No' . PHP_EOL;


$memo = [];
function generateAllPermutations(string $text): array {
	global $memo;

	$text_length = strlen($text);

	// 再起完了条件
	if(isset($memo[$text])) {
		return $memo[$text];
	}
	if ($text_length < 2) {
		return [$text];
	}

	$permutations = [];
	for ($i = 0; $i < $text_length; $i++) {
		$char = $text[$i]; // 1文字選択
		$remain_char = substr($text, 0, $i) . substr($text, $i + 1); // 残りの文字列

		$all_permutations = generateAllPermutationStrs($remain_char);
		$memo[$remain_char] = $all_permutations;
		foreach ($all_permutations as $permutation) {
			$permutations[] = $char . $permutation;
		}
	}

	return $permutations;
}