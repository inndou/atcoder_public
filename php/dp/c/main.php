<?php

[$n] = fscanf(STDIN, "%d");


$happiness[-1] = array_fill(0, 3, 0);
$i = 0;
while ($stdin = trim(fgets(STDIN))) {
	[$a, $b, $c] = explode(' ', $stdin);

	$happiness[$i][0] =  max( $happiness[$i - 1][1] + (int)$a, $happiness[$i - 1][2] + (int)$a);
	$happiness[$i][1] =  max($happiness[$i - 1][0] + (int)$b, $happiness[$i - 1][2] + (int)$b);
	$happiness[$i][2] =  max($happiness[$i - 1][0] + (int)$c, $happiness[$i - 1][1] + (int)$c);
	$i++;
}

echo max($happiness[$n - 1]) . PHP_EOL;