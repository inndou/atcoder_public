<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$forward_maxes = array_fill(0, $n + 1, PHP_INT_MIN);
$forward_mins = array_fill(0, $n + 1, PHP_INT_MAX);
$backward_maxes = array_fill(0, $n + 1, PHP_INT_MIN);
$backward_mins = array_fill(0, $n + 1, PHP_INT_MAX);
// TODO cumsのmax
for($i = 1; $i < $n + 1; $i++) {
    $forward_maxes[$i] = max($forward_maxes[$i - 1], $as[$i - 1]);
    $forward_mins[$i] = min($forward_mins[$i - 1], $as[$i - 1]);
}
for($i = $n - 1; $i >= 0; $i--) {
    $backward_maxes[$i] = max($backward_maxes[$i + 1], $as[$i]);
    $backward_mins[$i] = min($backward_mins[$i + 1], $as[$i]);
}

$max = PHP_INT_MIN;
for($i = 0; $i < $n; $i++) {
    $max = max($)
}

