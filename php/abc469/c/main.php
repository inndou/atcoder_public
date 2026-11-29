<?php

[$n] = fscanf(STDIN, "%d");
[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$cums = array_fill(0, $n + 1, 0);
$dists = [];
for($i = 1; $i < $n + 1; $i++) {
    if($s[$i - 1] === 'o') {
        $cums[$i] = $cums[$i - 1] + 1;
    } else {
        $dists[] = $i - 1;
        $cums[$i] = $cums[$i - 1];
    }
}

for($i = 1; $i < $n + 1; $i++) {
    $o_cnt = $cums[$i];
    if(isset($dists[$i - 1])) {
        echo $dists[$i - 1] + 1 . PHP_EOL;
    } else {
        echo $n . PHP_EOL;
    }
}

