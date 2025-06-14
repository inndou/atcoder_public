<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$wins = array_fill(0, $n, 0);
for($i = 0; $i < $n; $i++) {
    [$s] = fscanf(STDIN, "%s");
    for($j = 0; $j < $n; $j++) {
        if(substr($s, $j, 1) === 'o') {
            $wins[$i]++;
        }
    }
}

arsort($wins);

$keys = array_keys($wins);
$keys = array_map(fn($x) => $x + 1, $keys);
echo implode(' ', $keys) . PHP_EOL;
