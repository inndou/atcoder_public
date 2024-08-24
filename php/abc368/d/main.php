<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $k] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$bas = [];
for ($i = 0; $i < $n - 1; $i++) {
	$stdin = trim(fgets(STDIN));
	[$a, $b] = array_map('intval', explode(' ', $stdin));
	$bas[$b] = $a;
}

$vs = explode(' ', trim(fgets(STDIN)));

$maps = [];
function recurse($cur) {
	global $bas, $maps;
	if(isset($bas[$cur]) === false) {
		return;
	}

	$maps[$bas[$cur]] = true;
	recurse($bas[$cur]);
}

foreach ($vs as $v) {
	$maps[$v] = true;
	recurse($v);
}

echo count($maps) . PHP_EOL;


