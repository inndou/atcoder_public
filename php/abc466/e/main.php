<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $k] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$abs = [];
for($i = 0; $i < $n; $i++) {
    [$a, $b] = fscanf(STDIN, "%d %d");
    $abs[] = [$a, $b];
}

$dists = array_fill(0, $n, 0);




