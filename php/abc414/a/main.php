<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $l, $r] = fscanf(STDIN, "%d %d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ans = 0;
for($i = 0; $i < $n; $i++) {
    [$x, $y] = fscanf(STDIN, "%d %d");
    if($x <= $l && $y >= $r) {
        $ans++;
    }
}

echo $ans . PHP_EOL;

