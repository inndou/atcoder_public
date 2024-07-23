<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $x, $y] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$red = 1;
$blue = 0;
for($i = $n; $i > 1; --$i) {
	// 1
	$red = $red;
	$blue += $red * $x;

	// 2
	$red += $blue;
	$blue = $blue * $y;
}

echo $blue . PHP_EOL;

