<?php

[$n ,$k] = fscanf(STDIN, "%d %d");
$as = explode(' ', trim(fgets(STDIN)));

$ok = (int)$n;
$ng = -1;

while (($ok - $ng) > 1) {
	$mid = intdiv($ok + $ng, 2);
	if($as[$mid] < $k) {
		$ng = $mid;
	} else {
		$ok = $mid;
	}
}

if($ok === $n) {
	echo -1;
} else {
	echo $ok;
}