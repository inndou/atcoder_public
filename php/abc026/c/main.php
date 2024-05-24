<?php


[$n] = fscanf(STDIN, "%d");
$bs = [];
while ([$b] = fscanf(STDIN, "%d")) {
	$bs[] = $b;
}

arsort($bs);

// treeの作成
$trees = [];
foreach ($bs as $key => $b) {
	if(isset($trees[$b]) === false) {
		$trees[$b][] = $key + 2;
		continue;
	}
	$trees[$b] = $trees[$b] ?? [];
	$trees[$b][] = $key + 2;
}

function search($b) {
	global $trees;

	// 再帰完了条件
	if( isset($trees[$b]) === false) {
		return 1;
	}

	$min = PHP_INT_MAX;
	$max = 0;
	foreach ($trees[$b] as $tree) {
		$value = search($tree);
		$min = min($min, $value);
		$max = max($max, $value);
	}

	return $min + $max + 1;
}

echo search(1) . PHP_EOL;


