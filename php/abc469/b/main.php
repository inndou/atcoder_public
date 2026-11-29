<?php

[$n] = fscanf(STDIN, "%d");
[$s] = fscanf(STDIN, "%s");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ans = 0;
for($i = 0; $i < $n; $i++) {
    if(
        (isset($s[$i - 1]) === false || $s[$i - 1] === 'x')
        && (isset($s[$i + 1]) === false || $s[$i + 1] === 'x')
        && $s[$i] === 'x'
    ) {
        $ans++;
    }
}

echo $ans . PHP_EOL;
