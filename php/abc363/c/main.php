<?php

[$n, $k] = fscanf(STDIN, "%d %d");
[$s] = fscanf(STDIN, "%s");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


function is_palindrome($substring) {
	return $substring === strrev($substring);
}

// $textを組み合わせたすべての順列の作成
$memo = [];
function generateAllPermutations(string $text): array {
	global $memo;

	$text_length = strlen($text);

	// 再起完了条件
	if(isset($memo[$text])) {
		return $memo[$text];
	}
	if ($text_length < 2) {
		return [$text => true];
	}

	$permutations = [];
	for ($i = 0; $i < $text_length; $i++) {
		$char = $text[$i]; // 1文字選択
		$remain_char = substr($text, 0, $i) . substr($text, $i + 1); // 残りの文字列

		$all_permutations = generateAllPermutations($remain_char);
		$memo[$remain_char] = $all_permutations;
		foreach ($all_permutations as $permutation => $bool) {
			$permutations[$char . $permutation] = true;
		}
	}

	return $permutations;
}

$all_permutations = generateAllPermutations($s);

$ans = 0;
foreach ($all_permutations as $permutation => $bool) {
	$has_palindrome = false;

	for ($i = 0; $i <= $n - $k; $i++) {
		$string = substr($permutation, $i, $k);
		if ($string === strrev($string)) {
			$has_palindrome = true;
			break;
		}
	}

	if ($has_palindrome === false) {
		$ans++;
	}
}

echo $ans . PHP_EOL;




