<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
$cums = array_fill(0, $n + 1, 0);
while ($stdin = trim(fgets(STDIN))) {
	[$l, $r] = explode(' ', $stdin);
    $cums[$l - 1]++;
    $cums[$r]--;
}

$value_min = PHP_INT_MAX;
$value = 0;
for($i = 0; $i < $n; $i++) {
    $value += $cums[$i];
    if ($value < $value_min) {
        $value_min = $value;
    }
}

echo $value_min . PHP_EOL;
