<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m, $k] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$dists = array_fill(0, $n, 0);
$anss = [];
for($i = 0; $i < $k; $i++) {
    [$a, $b] = fscanf(STDIN, "%d %d");
    $a--; $b--;
    $dists[$a]++;

    if($dists[$a] >= $m) {
        $anss[] = $a + 1;
    }
}

if(count($anss) > 0) {
    echo implode(' ', $anss) . PHP_EOL;
}





