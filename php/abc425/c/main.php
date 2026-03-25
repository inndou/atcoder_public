<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $q] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$a_doubles = array_merge($as, $as);
$cums = array_fill(0, 2 * $n + 1, 0);
for($i = 1; $i <= 2 * $n; $i++) {
    $cums[$i] = $cums[$i - 1] + $a_doubles[$i - 1];
}

$index = 0;
for($i = 0; $i < $q; $i++) {
    $queries = array_map('intval', explode(' ', trim(fgets(STDIN))));

    if($queries[0] === 1) {
        $c = $queries[1];
        $index = ($index + $c) % $n;
    } else {
        $l = $queries[1];
        $r = $queries[2];

        echo $cums[$index + $r] - $cums[$index + $l - 1] . PHP_EOL;
    }
}

