<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $q] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$cums = array_fill(0, $n + 1, 0);
for($i = 1; $i <= $n; $i++) {
    $cums[$i] = $cums[$i - 1] + $as[$i - 1];
}

//print_r($cums);
for($i = 0; $i < $q; $i++) {
    [$l, $r] = fscanf(STDIN, "%d %d");
//    echo $l, ':', $r . PHP_EOL;
    echo $cums[$r] - $cums[$l - 1] . PHP_EOL;
}
