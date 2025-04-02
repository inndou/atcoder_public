<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$dists = [];
$ans = PHP_INT_MAX;
for($i = 0; $i < $n; $i++) {
    if(isset($dists[$as[$i]])) {
        [$i_pre, $max] = $dists[$as[$i]];
        $dists[$as[$i]] = [$i_pre, min($max, $i - $i_pre + 1)];
        $ans = min($ans, $i - $i_pre + 1);
    } else {
        $dists[$as[$i]] = [$i, PHP_INT_MAX];
    }
}

if($ans === PHP_INT_MAX) {
    echo -1 . PHP_EOL;
    exit;
}
echo $ans . PHP_EOL;


