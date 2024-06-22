<?php

//[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

[$sx, $sy] = fscanf(STDIN, "%d %d");
[$tx, $ty] = fscanf(STDIN, "%d %d");


// yによる補正
$sx = $sx + $sy * 0.5;
$tx = $tx + $ty * 0.5;

// 2ブロックにまたぐことによる修正
if($sy % 2 == 0) {
	$sx = intdiv($sx, 2);
} else {
	$sx = intdiv($sx + 1, 2);
}
if($ty % 2 == 0) {
	$tx = intdiv($tx, 2);
} else {
	$tx = intdiv($tx + 1, 2);
}

$dist_x = abs($tx - $sx);
$dist_y = abs($ty - $sy);

echo number_format($dist_x + $dist_y, '0', '', '') . PHP_EOL;
