<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


$ans = str_repeat('-', $n);
$mid = intdiv($n, 2);
if($n % 2 === 0) {
    $ans[$mid] = '=';
    $ans[$mid - 1] = '=';
} else {
    $ans[$mid] = '=';
}

echo $ans . PHP_EOL;