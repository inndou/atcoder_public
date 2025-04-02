<?php

[$x] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ans = 0;
for($i = 1; $i <=9 ; $i++) {
    for($j = 1; $j <=9 ; $j++) {
        if($i * $j !== $x) {
            $ans += $i * $j;
        }
    }
}

echo $ans . PHP_EOL;
