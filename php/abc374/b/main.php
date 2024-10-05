<?php

[$s] = fscanf(STDIN, "%s");
[$t] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$max = max(strlen($s), strlen($t));
for($i = 0; $i < $max; $i++) {
	if(!isset($s[$i]) || !isset($t[$i]) || $s[$i] !== $t[$i]) {
		echo $i + 1 . PHP_EOL;
		exit;
	}
}

echo 0 . PHP_EOL;