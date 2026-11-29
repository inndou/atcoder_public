<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$dists = [];
for($i = 1; $i * $i < $n; $i++) {
    for($j = $i + 1; $j * $j < $n; $j++) {
        if($i ** 2 + $j ** 2 > $n) break;
        $dists[$i ** 2 + $j ** 2] ??= 0;
        $dists[$i ** 2 + $j ** 2]++;
    }
}

$value_set = [];
foreach ($dists as $key => $value) {
    if($value === 1) {
        $value_set[$key] = true;
    }
}
ksort($value_set);
$anss = array_keys($value_set);
echo count($anss) . PHP_EOL;
echo implode(' ', $anss) . PHP_EOL;
