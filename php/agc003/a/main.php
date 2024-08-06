<?php

[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$dists = [];
for($i = 0; $i < strlen($s); $i++) {
	$dists[$s[$i]] = $dists[$s[$i]] ?? 0;
	$dists[$s[$i]]++;
}

$vertical = false;
if(
	(isset($dists['N']) === false && isset($dists['S']) === false)
	|| (isset($dists['N']) === true && isset($dists['S']) === true && $dists['N'] > 0 && $dists['S'] > 0)
) {
	$vertical = true;
}
$horizontal = false;
if(
	(isset($dists['W']) === false && isset($dists['E']) === false)
	|| (isset($dists['W']) === true && isset($dists['E']) === true && $dists['W'] > 0 && $dists['E'] > 0)
) {
	$horizontal = true;
}
if($vertical === true && $horizontal === true) {
	echo 'Yes' . PHP_EOL;
} else {
	echo 'No' . PHP_EOL;
}
