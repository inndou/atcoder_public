<?php

[$b] = fscanf(STDIN, "%d");


$ok = -1;
$ng = PHP_INT_MAX;
while ($ng - $ok > 1) {
	$mid = intdiv((int)($ok + $ng), 2);
	if(pow($mid, $mid) <= $b) {
		$ok = $mid;
	} else {
		$ng = $mid;
	}
}

if(pow($ok, $ok) === $b) {
	echo $ok . PHP_EOL;
} else {
	echo '-1' . PHP_EOL;
}


