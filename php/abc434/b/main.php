<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
$dists = array_fill(0, $m, 0);
$nums = array_fill(0, $m, 0);
while ($stdin = trim(fgets(STDIN))) {
	[$a, $b] = array_map('intval', explode(' ', $stdin));
    $a--;
    $dists[$a] += $b;
    $nums[$a]++;
}

for($i = 0; $i < $m; $i++) {
    echo $dists[$i] / $nums[$i] . PHP_EOL;
}

