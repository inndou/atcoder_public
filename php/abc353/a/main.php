<?php



[$n] = fscanf(STDIN, "%d");
$hs = explode(' ', trim(fgets(STDIN)));

$first = $hs[0];

$ans = -1;
foreach ($hs as $key => $h) {
	if($first < $h) {
		$ans = $key + 1;
		break;
	}
}

echo $ans . PHP_EOL;