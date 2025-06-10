<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$as_reverse = array_reverse($as);
$cums = array_fill(0, $n + 1, 0);
for ($i = 1; $i <= $n; $i++) {
    $cums[$i] = $cums[$i - 1] + $as_reverse[$i - 1];
}

$ans = 0;
for ($i = 0; $i < $n - 1; $i++) {
    $ans += $as[$i] * $cums[$n - $i - 1];
}

echo $ans . PHP_EOL;
