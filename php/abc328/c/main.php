<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $q] = fscanf(STDIN, "%d %d");
[$s] = fscanf(STDIN, "%s");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$dists = array_fill(0, $n, 0);
for($i = 1; $i < $n; $i++){
    if(substr($s, $i - 1, 1) === substr($s, $i, 1)){
        $dists[$i] += 1;
    }
}


$cums = array_fill(0, $n + 1, 0);
$cums[0] = 0;
for($i = 1; $i < $n + 1; $i++){
    $cums[$i] = $cums[$i - 1] + $dists[$i - 1];
}

for($i = 0; $i < $q; $i++){
    [$l, $r] = fscanf(STDIN, "%d %d");
    echo $cums[$r] - $cums[$l] . PHP_EOL;
}
