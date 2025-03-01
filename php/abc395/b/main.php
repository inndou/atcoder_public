<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$maps = array_fill(1, $n, array_fill(1, $n, ''));
for($i = 1; $i <= $n; $i++) {
    $j = $n + 1 - $i;
    if($i <= $j) {
        if($i % 2 == 0) {
            $char = '.';
        } else {
            $char = '#';
        }
        for($k = $i; $k <= $j; $k++) {
            for($l = $i; $l <= $j; $l++) {
                $maps[$k][$l] = $char;
            }
        }
    }
}

foreach ($maps as $map) {
    echo implode('', $map) . PHP_EOL;
}