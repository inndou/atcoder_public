<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

for($i = 0; $i <= $n; $i++) {
    for($j = 0; $j <= $n; $j++) {
        for ($k = 0; $k <= $n; $k++) {
            if($i + $j + $k > $n) continue;
            echo "{$i} {$j} {$k}" . PHP_EOL;
        }
    }
}
