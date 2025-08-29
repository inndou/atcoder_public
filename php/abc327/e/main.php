<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$ps = array_map('intval', explode(' ', trim(fgets(STDIN))));

//sort($ps); // TODO 並び順は固定

$ans = PHP_INT_MIN;
$numerator = 0;
$denominator = 0;
for($k = 1; $k < $n; $k++) {
    $numerator += $ps[$n - $k] * (0.9 ** ($k - 1));
    $denominator += (0.9 ** ($k - 1));
    $minus = 1200 / sqrt($k);
    $ans = max($ans, $numerator / $denominator - $minus);
}
echo $ans . PHP_EOL;






