<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$grids = [];
while ($stdin = trim(fgets(STDIN))) {
	$grids[] = str_split($stdin);
}

$dists = [];

for($i = 0; $i <= $n - $m; $i++) {
    for($j = 0; $j <= $n - $m; $j++) {
        $dist = '';
        for($k = 0; $k < $m; $k++) {
            for($l = 0; $l < $m; $l++) {
                $dist .= $grids[$i + $k][$j + $l];
            }
        }
        $dists[$dist] = true;
    }
}

echo count($dists) . PHP_EOL;

