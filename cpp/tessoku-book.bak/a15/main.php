<?php

[$n] = fscanf(STDIN, "%d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));

asort($as);

$a_prev = null;
$count = 0;
foreach ($as as $key => $a) {
    if($a_prev !== $as[$key]) {
        $a_prev = $as[$key];
        $count++;
    }
    $as[$key] = $count;
}

ksort($as);

echo implode(' ', $as) . PHP_EOL;

