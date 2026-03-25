<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$max = 19;
$repunits = [];
for($i = 0; $i < $max; $i++) {
    $num_i = str_repeat('1', $i + 1);
    for($j = 0; $j < $max; $j++) {
        $num_j = str_repeat('1', $j + 1);
        for ($k = 0; $k < $max; $k++) {
            $num_k = str_repeat('1', $k + 1);
            $key = (int)$num_i + (int)$num_j + (int)$num_k;
            $repunits[$key] = true;
        }
    }
}

ksort($repunits);
$anss = array_keys($repunits);
echo $anss[$n - 1] . PHP_EOL;