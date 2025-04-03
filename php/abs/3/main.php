<?php

[$n] = fscanf(STDIN, '%d');
$as = explode(' ', trim(fgets(STDIN)));

function hoge($as, $count) {
	$a_tmps = [];
	$is_even = true;
	foreach ($as as $a) {
		if ($a % 2 !== 0) {
			$is_even = false;
		}
		$a_tmps[] = intdiv($a, 2);
	}

	// 再帰完了条件
	if ($is_even === false) {
		echo $count . PHP_EOL;
		exit;
	}

	countHouse($a_tmps, ++$count);
}

countHouse($as, 0);