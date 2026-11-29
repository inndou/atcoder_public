<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$imos = array_fill(0, $n + 1, 0);
for($i = 0; $i < $m; $i++) {
    [$l, $r] = fscanf(STDIN, "%d %d");
    $l--; $r--;
    $imos[$l] += 1;
    $imos[$r + 1] -= 1;
}
//print_r($imos);

$cums = array_fill(0, $n + 1, 0);
for($i = 1; $i < $n + 1; $i++) {
    $cums[$i] = $cums[$i - 1] + $imos[$i - 1];
}
array_shift($cums);
echo implode(' ', $cums) . PHP_EOL;

