<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $l, $r] = fscanf(STDIN, "%d %d %d");
[$s] = fscanf(STDIN, "%s");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$alplhs = range('a', 'z');
//$cums = [];
//for($i = 0; $i < 26; $i++) {
//    $char = $alplhs[$i];
//}
$alplhs = array_flip($alplhs);
foreach($alplhs as $char => $index) {
    $alplhs[$char] = 0;
}

$cums = array_fill(0, $n + 1, $alplhs);
for($i = 1; $i < $n + 1; $i++) {
    $cums[$i] = $cums[$i - 1];
    $char = $s[$i - 1];
    $cums[$i][$char]++;
}

$sum = 0;
for($i = 0; $i < $n; $i++) {
    $char = $s[$i];
    $sum += $cums[min($n, $i + $r + 1)][$char] - $cums[min($n, $i + $l)][$char];
}
echo $sum . PHP_EOL;


