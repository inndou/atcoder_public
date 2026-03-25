<?php

//[$n] = fscanf(STDIN, "%d");
[$s, $a, $b, $x] = fscanf(STDIN, "%d %d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$total = $a + $b;

$base_second = intdiv($x, $total);
$rest_second = $x % $total;
$ans = $base_second * $a * $s;
if($rest_second > $a) {
    $ans += $a * $s;
} else {
    $ans += $rest_second * $s;
}

echo $ans . PHP_EOL;
