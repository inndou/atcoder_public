<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$xys = [];
for($i = 0; $i < $n; $i++) {
	$xys[] = fscanf(STDIN, "%d %d");
}

[$s] = fscanf(STDIN, "%s");

$ss = str_split($s);


$maps = [];
foreach ($xys as $key => $xy) {
	[$x, $y] = $xy;
	$maps[$y] = $maps[$y] ?? [];
	$maps[$y][$x] = $ss[$key];
}

foreach ($maps as $y => $xss) {
	ksort($xss);

	$has_right = false;
	$has_left = false;
	foreach ($xss as $x => $s) {
		if($s === 'R') {
			$has_right = true;
		}
		if($s === 'L' && $has_right === true) {
			echo 'Yes' . PHP_EOL;
			exit;
		}
	}
}


echo 'No' . PHP_EOL;
