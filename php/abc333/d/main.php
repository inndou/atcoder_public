<?php



[$n] = fscanf(STDIN, "%d");
$graphs = [];
while ($stdin = trim(fgets(STDIN))) {
	[$u, $v] = explode(' ', $stdin);
	$graphs[$u][] = $v;
	$graphs[$v][] = $u;
}

// 1からの再帰処理

$tmp = function ($node, $size) use (&$tmp, $graphs, &$visited) {
	// 再帰完了条件
	if(isset($visited[$node]) === true) {
		return $size; // TODO
	}

	$visited[$node] = true;
	$size++;

	foreach ($graphs[$node] as $next_node) {
		$size = $tmp($next_node, $size);
	}
	return $size;
};


$sizes = [];
foreach ($graphs[1] as $next_node) {
	$visited = [1 => true];
	$sizes[] = $tmp($next_node, 0);
}

$size_max = max($sizes);
$ans = array_sum($sizes) - $size_max + 1;

echo $ans . PHP_EOL;

