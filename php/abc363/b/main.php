<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $t ,$p] = fscanf(STDIN, "%d %d %d");
$ls = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

for($day = 0; $day < 100; $day++) {
	$count = 0;
	foreach ($ls as $l) {
		if ($l + $day >= $t) {
			$count++;
		}
	}
	if ($count >= $p) {
		echo $day . PHP_EOL;
		exit;
	}
}

