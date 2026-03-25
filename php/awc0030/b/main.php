<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$pts = [];
for($i = 0; $i < $n; $i++) {
    [$p, $t] = fscanf(STDIN, "%d %d");
    $pts[$i] = [$p, $t];
}
//print_r($pts);
for($i = 0; $i < $m; $i++) {
    $kss = array_map('intval', explode(' ', trim(fgets(STDIN))));
    $k = $kss[0];
    $ss = array_slice($kss, 1);
    $one = PHP_INT_MAX;
    $zero = PHP_INT_MAX;
    for($j = 0; $j < $k; $j++) {
        $s = $ss[$j] - 1;
        [$p, $t] = $pts[$s];
//        echo $p, ' ', $t . PHP_EOL;
        if($t === 0) {
            $zero = min($zero, $p);
        } else if($t === 1) {
            $one = min($one, $p);
        }
    }
    if($one === PHP_INT_MAX || $zero ===PHP_INT_MAX) {
        echo -1 . PHP_EOL;
    } else {
        echo $one + $zero . PHP_EOL;
    }
}

