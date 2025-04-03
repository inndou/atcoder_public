<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$count = 1;
while(true) {
	rsort($as, SORT_NUMERIC);
	$as[0]--;
	$as[1]--;
	$plus_count = 0;
	foreach ($as as $a) {
		if ($a > 0) {
			$plus_count++;
		}
	}
	if($plus_count <= 1) {
		break;
	}
	$count++;
}

echo $count . PHP_EOL;
