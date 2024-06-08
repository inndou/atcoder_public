<?php


[$q] = fscanf(STDIN, "%d");
$ans = '';
while ($stdin = trim(fgets(STDIN))) {
	$queries = explode(' ', $stdin);
	if($queries[0] === '1') {
		$ans .= str_repeat($queries[1], $queries[2]);
	} else {
		$char = substr($ans, 0, $queries[1]);
		if($char === '') {
			$ans_tmp = 0;
		} else {
			$chars = str_split($char);
			$char_counts = array_count_values($chars);
			$ans_tmp = 0;
			foreach ($char_counts as $i => $char_count) {
				$ans_tmp += pow($char_count, 2);
			}
		}
		echo $ans_tmp . PHP_EOL;
		$ans = substr_replace($ans, '', 0, $queries[1]);
		$hoge= '';
	}
}


