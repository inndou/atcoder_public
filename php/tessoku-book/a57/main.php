<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $q] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

define('LEVEL', 30);

$dp = array_fill(0, LEVEL, array_fill(0, $n, -1));
for($i = 0; $i < $n; $i++) {
    $dp[0][$i] = $as[$i] - 1;
}

for($i = 1; $i < LEVEL; $i++) {
    for($j = 0; $j < $n; $j++) {
        $dp[$i][$j] = $dp[$i - 1][$dp[$i - 1][$j]];
    }
}

for($i = 0; $i < $q; $i++) {
    [$x, $y] = fscanf(STDIN, "%d %d");
    $position_cur = $x - 1;
    for($j = 0; $j < LEVEL; $j++) {
        if((($y >> $j) & 1) === 1) {
            $position_cur = $dp[$j][$position_cur];
        }
    }
    echo $position_cur + 1 . PHP_EOL;
}
