<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $q] = fscanf(STDIN, "%d %d");
$xs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$dists = array_fill(0, $n, 0);
$anss = [];
for ($i = 0; $i < $q; $i++) {
    $x = $xs[$i] - 1;
    if($x > -1) {
        $dists[$x]++;
        $anss[] = $x + 1;
    } else {
        ksort($dists);
        asort($dists);
        $key = key($dists);
        $dists[$key]++;
        $anss[] = $key + 1;
    }
}

echo implode(' ', $anss) . PHP_EOL;
