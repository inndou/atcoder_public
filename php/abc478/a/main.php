<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$j = 0;
$dists = array_fill(0, $n, 0);
for($i = 0; $i < $m; $i++) {
    $dists[$j]++;
    $j++;
    if($j === $n) {
        $j = 0;
    }
}

for($i = 0; $i < $n; $i++) {
    echo $dists[$i] . PHP_EOL;
}


