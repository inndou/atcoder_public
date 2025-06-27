<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$base_scs = [];
for ($i = 0; $i < $n; $i++) {
//while ($stdin = trim(fgets(STDIN))) {
    $stdin = trim(fgets(STDIN));
	[$s, $c] = explode(' ', $stdin);
    $base = $s;
    while ($base % 2 === 0) {
        $base = intdiv($base, 2);
    }
    $base_scs[$base] ??= [];
    $base_scs[$base][$s] ??= 0;
    $base_scs[$base][$s] += intval($c);
}


$LIMIT =60;
$ans = 0;
foreach ($base_scs as $base => $scs) {
    $array = [];
    for($i = 0; $i < $LIMIT; $i++) {
        if($base > 10 ** 20) {
            continue;
        }

        if(isset($scs[$base])) {
            $array[$base] = $scs[$base];
        } else {
            $array[$base] = 0;
        }
        $base *= 2;
    }

    foreach ($array as $s => $c) {
        $c = $array[$s]; // refresh
        if(isset($array[$s * 2])) {
            $array[$s * 2] += intdiv($c, 2);
            $array[$s] = $c % 2;
        }
    }

    foreach ($array as $s => $c) {
        $ans += $c;
    }
}

echo $ans . PHP_EOL;























