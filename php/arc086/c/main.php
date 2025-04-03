<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $k] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$maps = [];
foreach($as as $a) {
	$maps[$a] = $maps[$a] ?? 0;
	$maps[$a]++;
}

arsort($maps);

$count = 0;
$ans = 0;
foreach ($maps as $a => $num) {
	if($count >= $k) {
		$ans += $num;
	}
	$count++;
}

echo $ans . PHP_EOL;

