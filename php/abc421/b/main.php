<?php

//[$n] = fscanf(STDIN, "%d");
[$x, $y] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$a_pre2 = $x;
$a_pre1 = $y;
for($i = 0; $i < 8; $i++) {
    $a = act($a_pre1, $a_pre2);
    $a_pre2 = $a_pre1;
    $a_pre1 = $a;
//    echo $a . PHP_EOL;
}

echo $a . PHP_EOL;

function act(int $x, int $y): int {
    return intval(strrev($x + $y));
}


