<?php


[$n] = fscanf(STDIN, "%d");

$v = str_repeat($n, $n);

echo ($v % 998244353) . PHP_EOL;