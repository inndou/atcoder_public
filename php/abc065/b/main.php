<?php

[$n] = fscanf(STDIN, "%d");

$count = 1;
$maps = [];
while ($stdin = trim(fgets(STDIN))) {
	$maps[$stdin][] = $count;
	$count++;
}

$pos_pre = 2;
$visited = [];
$ans = PHP_INT_MAX;
function hoge($pos_pre, $count) {
	global $map_tmps, $nest_nums, $ans_set;
	// 完了条件
	if($pos_pre === 1) {
		$ans_set = min($ans_set, $count);
		return;
	}
	if(isset($nest_nums[$pos_pre])){
		return;
	}
	$nest_nums[$pos_pre] = true;
	if(!isset($map_tmps[$pos_pre])) {
		return;
	}

	foreach ($map_tmps[$pos_pre] as $pos_cur) {
		countHouse($pos_cur, $count + 1);
	}
}

countHouse($pos_pre, 0);

if($ans === PHP_INT_MAX) {
	echo -1 . PHP_EOL;
} else {
	echo $ans . PHP_EOL;
}