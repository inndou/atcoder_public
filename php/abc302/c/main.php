<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$ss = [];
while ($stdin = trim(fgets(STDIN))) {
	$ss[] = $stdin;
}

// 並び替えのパターンの作成
function generateAllPermutation(string $text): array {
	$text_length = strlen($text);

	// 再帰完了条件
	if($text_length < 2) {
		return [$text];
	}

	$array = [];
	for($i = 0; $i < $text_length; $i++) {
		$char = substr($text, $i, 1);
		$string_pre = substr($text, 0, $i);
		$string_post = substr($text, $i + 1);

		$string_returns = generateAllPermutation($string_pre . $string_post);

		foreach($string_returns as $string_return) {
			$array[] = $char . $string_return;
		}
	}
	return $array;
}

$ranges = range(0, $n - 1);
$all_permutations = generateAllPermutation(implode('', $ranges));
foreach($all_permutations as $permutation) {
	$strings = [];
	for($i = 0; $i < strlen($permutation); $i++) {
		$strings[] = $ss[$permutation[$i]];
	}
	$is_success = true;
	for ($i = 0; $i < $n - 1; $i++) {
		$count = 0;
		for ($j = 0; $j < $m; $j++) {
			if ($strings[$i][$j] !== $strings[$i + 1][$j]) {
				$count++;

				if ($count >= 2) {
					$is_success = false;
					break 2;
				}
			}
		}
	}

	if($is_success === true) {
		echo 'Yes' . PHP_EOL;
		exit();
	}
}

echo 'No' . PHP_EOL;













































