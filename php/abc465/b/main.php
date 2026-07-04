<?php

//[$n] = fscanf(STDIN, "%d");
[$x, $y, $l, $r, $a, $b] = fscanf(STDIN, "%d %d %d %d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ans = 0;
for($time = $a; $time < $b; $time++) {
    if($l <= $time && $time < $r) {
        $ans += $x;
    } else {
        $ans += $y;
    }
}

echo $ans . PHP_EOL;



