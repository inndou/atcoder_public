<?php

[$n] = fscanf(STDIN, "%d");
[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$dists = array_fill(0, $n + 1, 0);
$circle = 0;
for($i = 1; $i <= $n; $i++) {
    if($s[$i - 1] === 'o') {
        $circle++;
        $dists[$i] = $dists[$i - 1] + 1;
    } else {
        $dists[$i] = $dists[$i - 1];
    }
}

//print_r($dists);

$before_reverses = [];
$afters = [];
for($i = 1; $i < $n; $i++) {
    if($dists[$i] % 2 === 0) {
        $afters[] = $i + 1;
    } else {
        $before_reverses[] = $i + 1;
    }
}
$anss = array_merge(array_reverse($before_reverses), [1], $afters);
if($circle % 2 === 0) {
    echo implode(' ', $anss) . PHP_EOL;
} else {
    echo implode(' ', array_reverse($anss)) . PHP_EOL;
}

//$dists = array_fill(0, $n + 1, 0);
//for($i = $n - 1; $i >= 0; $i--) {
//    if($s[$i] === 'o') {
//        $dists[$i] = $dists[$i + 1] + 1;
//    } else {
//        $dists[$i] = $dists[$i + 1];
//    }
//}
//
//$ans = '';
//for($i = $n - 1; $i >= 0; $i--) {
//    if($dists[$i] % 2 === 0) {
//        $ans .= $s[$i];
//    } else {
//        if($s[$i] === 'o') {
//            $ans .= 'x';
//        } else {
//            $ans .= 'o';
//        }
//    }
//}
//
//echo $ans . PHP_EOL;
//for($i = $n - 1; $i >= 0; $i--) {
//
//}
//print_r($dists);
