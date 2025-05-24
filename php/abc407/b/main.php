<?php

//[$n] = fscanf(STDIN, "%d");
[$x, $y] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ans = 0;
for($i = 1; $i <= 6; $i++) {
    for($j = 1; $j <= 6; $j++) {
        if($i + $j >= $x || abs($i - $j) >= $y) {
            $ans++;
        }
    }
}
echo $ans / 36 . PHP_EOL;


