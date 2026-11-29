<?php

[$q] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$volume = 0;
$is_start = false;
for($i = 0; $i < $q; $i++) {
    [$a] = fscanf(STDIN, "%d");

    if($a === 1) {
        $volume++;
    } else if($a === 2) {
        if($volume >= 1) {
            $volume--;
        }
    } else {
        $is_start = !$is_start;
    }

    if($is_start === true && $volume >= 3 ) {
        echo 'Yes' . PHP_EOL;
    } else {
        echo 'No' . PHP_EOL;
    }

}

