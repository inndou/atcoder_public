<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $q] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$as = range(1, $n);
$count = 0;
for ($i = 0; $i < $q; $i++) {
    $queries = array_map('intval', explode(' ', trim(fgets(STDIN))));

    if($queries[0] === 1) {
        $p = $queries[1] - 1;
        $x = $queries[2];
        $as[($p + $count) % $n] = $x;
    } else if($queries[0] === 2) {
        $p = $queries[1] - 1;
        echo $as[($p + $count) % $n] . PHP_EOL;
    } else if($queries[0] === 3) {
        $k = $queries[1];
        $count += $k;
    }
}

