<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$ls = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$pre = 0;
$post = array_sum($ls);
$ans = PHP_INT_MAX;
for($i = 0; $i < $n; $i++) {
    $l = $ls[$i];
    $pre += $l;
    $post -= $l;
    $ans = min($ans, abs($pre - $post));
}

echo $ans . PHP_EOL;

