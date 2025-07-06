<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$ss = [];
for($i = 0; $i < $n; $i++) {
	[$s] = fscanf(STDIN, "%s");
    $ss[] = $s;
}


$dists = [];
for($i = 0; $i < $n; $i++) {
    for($j = 0; $j < $n; $j++) {
        if ($i === $j) {
            continue;
        }
        $dists[$ss[$i] . $ss[$j]] = true;
        $dists[$ss[$j] . $ss[$i]] = true;
    }
}

echo count($dists) . PHP_EOL;

