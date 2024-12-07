<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];

$t_pre = 0;
$water = 0;
while ($stdin = trim(fgets(STDIN))) {
	[$t, $v] = array_map('intval', explode(' ', $stdin));

    if($water > $t - $t_pre) {
        $water -= $t - $t_pre;
    } else {
        $water = 0;
    }
    $t_pre = $t;
    $water += $v;
}

echo $water . PHP_EOL;
