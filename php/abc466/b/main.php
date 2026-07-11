<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$dists = [];
for($i = 0; $i < $n; $i++) {
    [$c, $s] = fscanf(STDIN, "%d %d");
    if(isset($dists[$c]) === true) {
        $dists[$c] = max($dists[$c], $s);
    } else {
        $dists[$c] = $s;
    }
}
ksort($dists);
$anss = [];
for($i = 0; $i < $m; $i++) {
    if(isset($dists[$i + 1]) === true) {
        $anss[] = $dists[$i + 1];
    } else {
        $anss[] = -1;
    }
}
echo implode(' ', $anss) . PHP_EOL;
