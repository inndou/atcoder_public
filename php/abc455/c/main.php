<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $k] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$dists = [];
for($i = 0; $i < $n; $i++) {
    $a = $as[$i];
    $dists[$a] ??= 0;
    $dists[$a] += $a;
}

arsort($dists);
$dists = array_values($dists);
//print_r($dists);
$ans = 0;
for($i = $k; $i < count($dists); $i++) {
    $ans += $dists[$i];
}

echo $ans . PHP_EOL;

