<?php


[$a, $b] = fscanf(STDIN, "%d %d");

$ans = [1 => true, 2 => true, 3 => true];
if(isset($ans[$a]) === true) {
	unset($ans[$a]);
}
if(isset($ans[$b]) === true) {
	unset($ans[$b]);
}
if(count($ans) === 1) {
	echo key($ans) . PHP_EOL;
	exit;
}
echo -1 . PHP_EOL;


