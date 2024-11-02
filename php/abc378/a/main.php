<?php

//[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$maps = [];
foreach ($as as $a) {
	$maps[$a] = ($maps[$a] ?? 0) + 1;
}

$ans = 0;
foreach ($maps as $map) {
	if ($map >= 4) {
		$ans += 2;
	} else if($map >= 2) {
		$ans += 1;
	}
}
echo $ans . PHP_EOL;