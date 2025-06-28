<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];

$ans = 0;
while ($stdin = trim(fgets(STDIN))) {
	[$a, $b] = array_map('intval', explode(' ', $stdin));
    if($b > $a) {
        $ans++;
    }
}

echo $ans . PHP_EOL;
