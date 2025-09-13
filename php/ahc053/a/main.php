<?php

/**
 * $n = 500
 * $m = 50
 *
 */
[$n, $m, $l, $u] = fscanf(STDIN, "%d %d %d %d");

$as = [];
// $asの作成
for($i = 0; $i < $n; $i++) {
    $as[] = intval((($u - $l) / 2 + $l) / 10);
}
echo implode(' ', $as) . PHP_EOL;

$stdin = trim(fgets(STDIN));
$bs = array_map('intval', explode(' ', $stdin));

$anss = [];
for($i = 0; $i < $n; $i++) {
    $anss[] = intdiv($i, 10) + 1;
}
echo implode(' ', $anss) . PHP_EOL;

