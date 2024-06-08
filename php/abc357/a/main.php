<?php

// [$n] = fscanf(STDIN, "%d %d");
 [$n, $m] = fscanf(STDIN, "%d %d");
$hs = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$ans = 0;
foreach ($hs as $h) {
	$m -= $h;
	if($m < 0) {
		break;
	}
	$ans++;
}

echo $ans . PHP_EOL;
