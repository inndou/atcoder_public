<?php

[$n] = fscanf(STDIN, "%d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ans = 0;
for($i = 0; $i < $n; $i++) {
    [$a, $b, $s] = fscanf(STDIN, "%d %d %s");
    if($s === 'take') {

    } else {
        $ans += $b - $a;
    }
}

echo $ans . PHP_EOL;



