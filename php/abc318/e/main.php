<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$dists = [];

foreach ($as as $key => $a) {
    $dists[$a][] = $key + 1;
}

//var_dump($dists);
$ans = 0;
foreach ($dists as $values) {
    $value_prev = null;
    $value_number = count($values);
    foreach ($values as $key => $value) {
        if($value_prev === null) {
            $value_prev = $value;
            continue;
        }

        $ans += ($value - $value_prev - 1) * $key * ($value_number - $key);
        $value_prev = $value;
    }
}

echo $ans . PHP_EOL;
