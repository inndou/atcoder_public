<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ans = 0;
for($i = 0; $i < $n; $i++) {
    for($j = $i; $j < $n; $j++) {
        $num = $as[$i] + $as[$j];
        while ($num % 2 === 0) {
            $num = intdiv($num, 2);
        }
        $ans += $num;
    }
}

echo $ans . PHP_EOL;