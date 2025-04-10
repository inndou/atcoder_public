<?php

[$h] = fscanf(STDIN, "%d");
[$q] = fscanf(STDIN, "%d");
//[$n, $l] = fscanf(STDIN, "%d %d");
//$ts = array_map('intval', explode(' ', trim(fgets(STDIN))));

for($i = 0; $i < $q; $i++) {
    $queries = array_map('intval', explode(' ', trim(fgets(STDIN))));
    $value = $queries[1];
    if($queries[0] === 0) {
        if($value === 0) {
            echo '-1' . PHP_EOL;
        } else {
            echo intdiv($value - 1 , 2) . PHP_EOL;
        }
    } else if($queries[0] === 1) {
        if($value >= 2 ** $h - 1 ) {
            echo '-1' . PHP_EOL;
        } else {
            echo ($value * 2) + 1 . PHP_EOL;
        }
    } else {
        if($value >= 2 ** $h - 1 ) {
            echo '-1' . PHP_EOL;
        } else {
            echo ($value * 2) + 2 . PHP_EOL;
        }
    }
}