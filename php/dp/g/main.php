<?php


[$n, $m] = fscanf(STDIN, "%d %d");
$xys = [];
while ([$x, $y] = fscanf(STDIN, "%d %d")) {
	$xys[] = [$x, $y];
}



$graphs = [];
foreach ($xys as $xy) {
	$graphs[$xy[0]][] = $xy[1];
}

$memos = [];
function search($node) {
	global $graphs, $memos;

	// 再帰完了条件
	if(isset($memos[$node])) {
		return $memos[$node];
	}
	if(isset($graphs[$node]) === false) {
		return 0;
	}

	$max = 0;
	foreach ($graphs[$node] as $node_next) {
		$max = max($max, search($node_next));
	}

	$memos[$node] = $max + 1;
	return $max + 1;
}

$max = 0;
for($i = 1; $i <= $n; $i++) {
	$max = max($max, search($i));
}
echo $max . PHP_EOL;
