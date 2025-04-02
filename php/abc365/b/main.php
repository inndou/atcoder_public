<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

asort($as);


$count = 0;
foreach($as as $key => $a ) {
	if($count === $n - 2) {
		echo $key + 1 . PHP_EOL;
	}
	$count++;
}



