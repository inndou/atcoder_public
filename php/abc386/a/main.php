<?php

[$a, $b, $c, $d] = fscanf(STDIN, "%d %d %d %d");

$dists = [];

$dists[$a] ??= 0;
$dists[$a] += 1;

$dists[$b] ??= 0;
$dists[$b] += 1;

$dists[$c] ??= 0;
$dists[$c] += 1;

$dists[$d] ??= 0;
$dists[$d] += 1;

if (count($dists) === 2) {
    echo 'Yes' . PHP_EOL;
} else {
    echo 'No' . PHP_EOL;
}