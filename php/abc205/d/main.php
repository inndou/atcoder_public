<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $q] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));


while ($stdin = trim(fgets(STDIN))) {
    $k = (int)$stdin;

    $ng = -1;
    $ok = $k + $n;
    while ($ok - $ng > 1) {
        $mid = intdiv($ok + $ng, 2);
        $minus = bsearch($mid, $as, $n) + 1;
        if ($mid - $minus >= $k) {
            $ok = $mid;
        } else {
            $ng = $mid;
        }
    }

    echo $ok . PHP_EOL;
}


function bsearch($i, &$as, $n): int
{
    $ok = -1;
    $ng = $n;
    while ($ng - $ok > 1) {
        $mid = intdiv($ok + $ng, 2);
        if ($as[$mid] <= $i) {
            $ok = $mid;
        } else {
            $ng = $mid;
        }
    }
    return $ok;
}
