<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$dists = [];
for($i = 0; $i < $n; $i++) {
    $dists[$i - $as[$i] + 1] ??= 0;
    $dists[$i - $as[$i] + 1]++;
}

$ans = 0;
for($i = 0; $i < $n; $i++) {
    $search = $i + $as[$i] + 1;
    $ans += $dists[$search] ?? 0;
}
echo $ans . PHP_EOL;



