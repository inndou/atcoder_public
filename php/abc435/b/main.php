<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ans = 0;
for ($i = 0; $i < $n; $i++) {
    $sum = 0;
    for ($j = $i; $j < $n; $j++) {
        $sum += $as[$j];
        for ($k = $i; $k <= $j; $k++) {
            if ($sum % $as[$k] === 0) {
                continue 2;
            }
        }
        $ans++;
    }
}

echo $ans . PHP_EOL;
