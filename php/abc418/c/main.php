<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $q] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$horizontal_imoss = [];
$array_max = 0;
for($i = 0; $i < $n; $i++) {
    $horizontal_imoss[$as[$i]] ??= 0;
    $horizontal_imoss[$as[$i]] += -1;
    $array_max = max($array_max, $as[$i]);
}

$horizontals = [];
$value = count($as);
for($i = 0; $i < $array_max; $i++) {
    if(isset($horizontal_imoss[$i])) {
        $value += $horizontal_imoss[$i];
    }
    $horizontals[$i] = $value;
}

$horizontal_cums = array_fill(0, $array_max + 1, 0);
for($i = 1; $i <= $array_max; $i++) {
    $horizontal_cums[$i] += $horizontals[$i - 1] + $horizontal_cums[$i - 1];
}

for($i = 0; $i < $q; $i++) {
    [$b] = fscanf(STDIN, "%d");
    if($b > $array_max) {
        echo -1 . PHP_EOL;
        continue;
    }
    echo $horizontal_cums[$b - 1] + 1 . PHP_EOL;
}
