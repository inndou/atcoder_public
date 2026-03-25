<?php

//[$n, ] = fscanf(STDIN, "%d");
[$n, $k] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ans = 0;
for($i = 0; $i <= $n; $i++) {
    $is = str_split((string)($i));
    if(array_sum($is) === $k) {
        $ans++;
    }
}

echo $ans . PHP_EOL;
