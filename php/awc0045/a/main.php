<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$ans = 0;
for($i = 0; $i < $n; $i++) {
    [$t, $p] = fscanf(STDIN, "%s %d");

    if($t === 'normal') {
        $ans += $p;
    } else {
        $ans += intdiv($p, 2);
    }
}
echo $ans . PHP_EOL;
