<?php

//[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

[$l, $r] = fscanf(STDIN, "%d %d");

// 295, 296, 416, 417

$ans = 0;
if($l <= 295 && 296 <= $r) {
    $ans++;
}
if($l <= 416 && 417 <= $r) {
    $ans++;
}

echo $ans . PHP_EOL;

