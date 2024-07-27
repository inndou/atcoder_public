<?php

//[$n] = fscanf(STDIN, "%d");
[$h, $w] = fscanf(STDIN, "%d %d");
[$sy, $sx] = explode(' ', trim(fgets(STDIN)));
$maps = [];
for($i = 0; $i < $h; $i++) {
	$stdin = trim(fgets(STDIN));
	$maps[] = str_split($stdin);
}
[$x] = fscanf(STDIN, "%s");


$pos = [$sy - 1, $sx - 1];
for($i = 0; $i < strlen($x); $i++) {
	$order = $x[$i];

	if($order === 'U') {
		if(isset($maps[$pos[0] - 1][$pos[1]]) && $maps[$pos[0] - 1][$pos[1]] === '.') {
			$pos[0]--;
		}
	} elseif($order === 'D') {
		if(isset($maps[$pos[0] + 1][$pos[1]]) && $maps[$pos[0] + 1][$pos[1]] === '.') {
			$pos[0]++;
		}
	} elseif($order === 'L') {
		if(isset($maps[$pos[0]][$pos[1] - 1]) && $maps[$pos[0]][$pos[1] - 1] === '.') {
			$pos[1]--;
		}
	} elseif($order === 'R') {
		if(isset($maps[$pos[0]][$pos[1] + 1]) && $maps[$pos[0]][$pos[1] + 1] === '.') {
			$pos[1]++;
		}
	}
}

echo ($pos[0] + 1) . ' ' . ($pos[1] + 1) . PHP_EOL;

