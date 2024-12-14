<?php

[$n, $r] = fscanf(STDIN, "%d %d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];

$t = $r;
while ($stdin = trim(fgets(STDIN))) {
	[$d, $a] = explode(' ', $stdin);

    if($d === '1' && $t >= 1600 && $t <= 2799) {
        $t += $a;
    } else if($d === '2' && $t >= 1200 && $t <= 2399) {
        $t += $a;
    }
}

echo $t . PHP_EOL;

