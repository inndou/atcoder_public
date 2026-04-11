<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $q] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$imos = array_fill(0, $n + 1, 0);
for($i = 0; $i < $q; $i++) {
    [$l, $r, $c] = fscanf(STDIN, "%d %d %d");
    $l--; $r--;
    $imos[$l] += $c;
    $imos[$r + 1] -= $c;
}

$cums = array_fill(0, $n + 1, 0);
for($i = 1; $i <= $n; $i++) {
    $cums[$i] = $cums[$i - 1] + $imos[$i - 1];
}
echo implode(' ', array_slice($cums, 1, $n)) . PHP_EOL;
