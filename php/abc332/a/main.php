<?php

[$m, $D] = fscanf(STDIN, "%d %d");
[$y, $m, $d] = fscanf(STDIN, "%d %d %d");

if($d === $D) {
	$d = 1;
	if($m === $m) {
		$m = 1;
		$y++;
	} else {
		$m++;
	}
} else {
	$d++;
}

echo "{$y} {$m} {$d}" . PHP_EOL;
