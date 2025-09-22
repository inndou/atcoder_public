<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$m = 0;
$mul = 1;
while($mul <= $n) {
    $mul *= 2;
    $m++;
}

echo $m . PHP_EOL;

$as = [ // TODO
    [2, 1, 2],
    [1, 2],
];

foreach($as as $a_values) {
    echo count($a_values) . ' ' . implode(' ', $a_values) . '' . PHP_EOL;
}

[$s] = fscanf(STDIN, "%s");

$ans = 1; // TODO

echo $ans . PHP_EOL;


// TODO フェニック木