<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$ds = array_map('intval', explode(' ', trim(fgets(STDIN))));

$cums = array_fill(0, $n + 1, 0);
for ($i = 1; $i < $n; $i++) {
    $cums[$i] = $cums[$i - 1] + $ds[$i - 1];
}

for($i = 0; $i < $n - 1; $i++) {
    $anss = [];
    for ($j = $i + 1; $j < $n; $j++) {
        $anss[] = $cums[$j] - $cums[$i];
    }
    echo implode(' ', $anss) . PHP_EOL;
}

