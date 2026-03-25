<?php

[$n, $k] = fscanf(STDIN, "%d %d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$sum = 0;
for($i = 0; $i < 10 ** 8 + 1; $i++) {
    $sum += ($n + $i);
    if($sum >= $k) {
        echo $i . PHP_EOL;
        exit;
    }
}

