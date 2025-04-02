<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$ss = [];
for($i = 0; $i < $n; $i++) {
    $ss[] = str_split(trim(fgets(STDIN)));
}
$ts = [];
for($i = 0; $i < $m; $i++) {
    $ts[] = str_split(trim(fgets(STDIN)));
}

for($i = 0; $i <= $n - $m; $i++) {
    for($j = 0; $j <= $n - $m; $j++) {
        $collect = true;
        for($k = 0; $k < $m; $k++) {
            for($l = 0; $l < $m; $l++) {
                if($ss[$i + $k][$j + $l] != $ts[$k][$l]) {
                    $collect = false;
                    continue 2;
                }
            }
        }
        if($collect === true) {
            echo ($i + 1) . ' ' . ($j + 1) . PHP_EOL;
            exit;
        }
    }
}
echo 'No' . PHP_EOL;



