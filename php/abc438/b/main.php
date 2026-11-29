<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
[$s] = fscanf(STDIN, "%s");
[$t] = fscanf(STDIN, "%s");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ans = PHP_INT_MAX;
for($i = 0; $i < $n - $m + 1; $i++) {
    $diff = 0;
    for($j = 0; $j < $m; $j++) {
        if($s[$i + $j] < $t[$j]) {
            $diff += $s[$i + $j] - $t[$j] + 10;
        } else {
            $diff += $s[$i + $j] - $t[$j];
        }
    }
    $ans = min($ans, $diff);
}
echo $ans . PHP_EOL;

