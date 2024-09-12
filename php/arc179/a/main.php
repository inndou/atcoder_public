<?php


 [$n, $k] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));




sort($as);

$min = 0;
$dists[0] = 0;
for($i = 0; $i < $n; $i++) {
	$dists[$i + 1] = $dists[$i] + $as[$i];
	$min = min($min, $dists[$i + 1]);
}

if($k >= 0) {
	echo 'Yes' . PHP_EOL;
	echo implode(' ', $as) . PHP_EOL;
} else if($min >= $k) {
	echo 'Yes' . PHP_EOL;
	echo implode(' ', $as) . PHP_EOL;
} else {
	echo 'No' . PHP_EOL;
	exit;

}




















//sort($as);
//
//$sums[0] = 0;
//for($i = 0; $i < $n; $i++) {
//	$sums[$i + 1] = $sums[$i] + $as[$i];
//}
//
//if($sums[0] >= $k) {
//	echo 'No' . PHP_EOL;
//	exit;
//}
//
//echo 'Yes' . PHP_EOL;
//echo implode(' ', $as) . PHP_EOL;
