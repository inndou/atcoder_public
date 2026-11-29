<?php

[$t] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

for($i = 0; $i < $t; $i++) {
    [$s] = fscanf(STDIN, "%s");
    $dists = [];
    for($j = 0; $j < strlen($s); $j++) {
        $char = $s[$j];
        $dists[$char] ??= 0;
        $dists[$char] ++;
    }
    arsort($dists);
    $values = array_values($dists);
    $keys = array_keys($dists);
    $k = 0
    $l = 1;
    for($j = 0; $j < strlen($s); $j++) {
        if($j % 2 === 0) {
            if($values[$k] === 0) {
                $k += 2;
            }
            $values[$k]--;
            echo $keys[$k];
        } else {
            if($values[$l] === 0) {
                $l += 2;
            }
            $values[$l]--;
            echo $keys[$l];
        }
    }
}

