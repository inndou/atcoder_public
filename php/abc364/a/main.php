<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
$before = '';
$count = 0;
while ($stdin = trim(fgets(STDIN))) {
	if($before === $stdin && $before === 'sweet' && $count !== $n - 1) {
		echo 'No' . PHP_EOL;
		exit;
	}
	$before = $stdin;
	$count++;
}

echo 'Yes' . PHP_EOL;



