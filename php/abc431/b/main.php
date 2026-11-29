<?php

[$x] = fscanf(STDIN, "%d");
[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$ws = array_map('intval', explode(' ', trim(fgets(STDIN))));
[$q] = fscanf(STDIN, "%d");
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ans = $x;
$is_ons = array_fill(0, $n, false);
for($i = 0; $i < $q; $i++) {
    [$p] = fscanf(STDIN, "%d");
    $p--;
    $w = $ws[$p];
    if($is_ons[$p] === true) {
        $ans -= $w;
        $is_ons[$p] = false;
    } else {
        $ans += $w;
        $is_ons[$p] = true;
    }
    echo $ans . PHP_EOL;
}

