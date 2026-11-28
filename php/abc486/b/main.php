<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


for($i = 0; $i < $m; $i++) {
    [$x, $y] = fscanf(STDIN, "%d %d");
    for($j = 0; $j < $n; $j++) {
        if($as[$j] === $x) {
            $as[$j] = $y;
        }
    }
}

sort($as);
echo implode(' ', $as) . PHP_EOL;

