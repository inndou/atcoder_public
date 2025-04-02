<?php

//[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$xys = [];
while ($stdin = trim(fgets(STDIN))) {
	$xys[] = explode(' ', $stdin);
}

$edge0 = pow($xys[0][0] - $xys[2][0], 2) + pow($xys[0][1] - $xys[2][1], 2);
$edge1 = pow($xys[1][0] - $xys[2][0], 2) + pow($xys[1][1] - $xys[2][1], 2);
$edge2 = pow($xys[0][0] - $xys[1][0], 2) + pow($xys[0][1] - $xys[1][1], 2);

if($edge0 + $edge1 === $edge2 || $edge1 + $edge2 === $edge0 || $edge2 + $edge0 === $edge1){
	echo 'Yes' . PHP_EOL;
} else {
	echo 'No' . PHP_EOL;
}


