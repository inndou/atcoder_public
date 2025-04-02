<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$maps = [];
while ($stdin = trim(fgets(STDIN))) {
	[$v1, $v2] = array_map('intval', explode(' ', $stdin));
	$maps[$v1][] = $v2;
	$maps[$v2][] = $v1;

}


// スタートの特定
$node_edges = array_fill(1, $n, 0);
foreach ($maps as $v1 => $v2s) {
	foreach ($v2s as $v2) {
		$node_edges[$v2]++;
	}
}

$start_end_nodes = [];
foreach ($node_edges as $node => $value) {
	if($value === 1) {
		$start_end_nodes[] = $node;
	} else if($value !== 2) {
		echo 'No' . PHP_EOL;
		exit;
	}
}

if(count($start_end_nodes) !== 2) {
	echo 'No' . PHP_EOL;
	exit;
}

echo 'Yes' . PHP_EOL;


































