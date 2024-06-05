<?php


 [$n, $k] = fscanf(STDIN, "%d %d");
$as = explode(' ', trim(fgets(STDIN)));

sort($as);

$sums[0] = 0;
for($i = 0; $i < $n; $i++) {
	$sums[$i + 1] = $sums[$i] + $as[$i];
}

if($sums[0] >= $k) {
	echo 'No' . PHP_EOL;
	exit;
}

echo 'Yes' . PHP_EOL;
echo implode(' ', $as) . PHP_EOL;
