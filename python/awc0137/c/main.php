<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $r] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));

$dists = [];
for($i = 0; $i < $n; $i++) {
    [$s, $e] = fscanf(STDIN, "%d %d");
    $dists[$s] ??= 0;
    $dists[$s]++;
}

print_r($dists);
print_r(array_count_values($dists));
