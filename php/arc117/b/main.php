<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$dists = [];
foreach ($as as $a) {
	$dists[$a] = $dists[$a] ?? 0;
	$dists[$a]++;
}
krsort($dists);

$ans = 1;
$count = 0;
$a_prev = 0;
foreach ($dists as $a => $cnt) {
	if ($count === 0) {
		$a_prev = $a;
		$count++;
		continue;
	}
	$ans = ($ans * ($a_prev - $a + 1)) % (pow(10, 9) + 7);
	$a_prev = $a;
	$count++;
}

$ans = ($ans * ($a_prev + 1)) % (pow(10, 9) + 7);

echo $ans . PHP_EOL;

